<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranPembayaranRequest;
use App\Http\Requests\PendaftaranPerbaikanDataRequest;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationStatusHistory;
use App\Models\File;
use App\Services\XenditInvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranPembayaranController extends Controller
{
    public function __construct(private readonly XenditInvoiceService $xenditInvoiceService) {}

    /**
     * Show the payment page for an approved application.
     */
    public function show(?string $kode = null): View|RedirectResponse
    {
        // Ambil kode dari route parameter atau query string
        $kode = $kode ?? request()->query('kode');
        $application = Application::where('registration_number', $kode)->firstOrFail();

        // Callback Xendit mungkin belum sampai (mis. aplikasi belum punya URL
        // publik), jadi status dicek langsung ke Xendit.
        $this->xenditInvoiceService->sinkronkanPendaftaran($application);

        // Jika ditolak atau perlu perbaikan, tetap tampilkan halaman pembayaran
        // dengan banner status + alasan agar user tahu kenapa diblokir.
        if (in_array($application->status, ['ditolak', 'perlu_perbaikan'], true)) {
            return view('pendaftaran.bayar', [
                'application' => $application,
            ]);
        }

        if ($application->payment_status === 'lunas') {
            // Pembayaran sudah selesai, arahkan wali ke pembuatan akun.
            return redirect()->route('pendaftaran.buatAkun', $kode);
        }

        if ($application->status !== 'diterima') {
            abort(403, 'Pendaftaran belum disetujui admin.');
        }

        return view('pendaftaran.bayar', [
            'application' => $application,
        ]);
    }

    /**
     * Show the document re-upload form for applications needing revision.
     */
    public function editDocuments(string $kode): View|RedirectResponse
    {
        $application = Application::where('registration_number', $kode)->firstOrFail();

        if ($application->status !== 'perlu_perbaikan') {
            abort(403, 'Halaman ini hanya untuk pendaftaran yang perlu perbaikan berkas.');
        }

        $currentRapors = $application->documents()
            ->where('is_current', true)
            ->where('type', 'rapor')
            ->with('file')
            ->orderBy('id')
            ->get()
            ->values();

        return view('pendaftaran.edit-documents', [
            'application' => $application,
            'raporGanjil' => $currentRapors->get(0),
            'raporGenap' => $currentRapors->get(1),
        ]);
    }

    /**
     * Store re-uploaded documents and return application to review queue.
     * Data pribadi pendaftar yang dikoreksi juga disimpan ke aplikasi agar
     * admin melihat data terbaru (bukan data lama yang salah).
     */
    public function updateDocuments(PendaftaranPerbaikanDataRequest $request, string $kode): RedirectResponse
    {
        $application = Application::where('registration_number', $kode)->firstOrFail();

        if ($application->status !== 'perlu_perbaikan') {
            abort(403, 'Halaman ini hanya untuk pendaftaran yang perlu perbaikan berkas.');
        }

        DB::transaction(function () use ($application, $request) {
            $currentRapors = $application->documents()
                ->where('is_current', true)
                ->where('type', 'rapor')
                ->orderBy('id')
                ->get()
                ->values();

            $existingSlots = [
                'rapor_ganjil' => $currentRapors->get(0),
                'rapor_genap' => $currentRapors->get(1),
            ];

            foreach (['rapor_ganjil', 'rapor_genap'] as $inputName) {
                if (! $request->hasFile($inputName)) {
                    continue;
                }

                if ($existingSlots[$inputName] !== null) {
                    $existingSlots[$inputName]->update(['is_current' => false]);
                }

                $file = $request->file($inputName);

                $path = $file->store('applications/documents', 'private');

                $fileModel = File::create([
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                    'size_bytes' => $file->getSize(),
                    'uploaded_by' => null,
                ]);

                ApplicationDocument::create([
                    'application_id' => $application->id,
                    'type' => 'rapor',
                    'file_id' => $fileModel->id,
                    'status' => 'menunggu',
                    'is_current' => true,
                ]);
            }

            // Simpan data pribadi yang dikoreksi wali (hanya field yang diisi).
            $dataPerbaikan = [];

            $fieldMap = [
                'nama_lengkap' => 'full_name',
                'tanggal_lahir' => 'birth_date',
                'asal_sekolah' => 'school_name',
                'wa_siswa' => 'phone_wa',
                'email' => 'email',
                'alamat' => 'address',
                'nama_wali' => 'guardian_name',
                'wa_wali' => 'guardian_phone',
            ];

            foreach ($fieldMap as $inputName => $column) {
                if ($request->filled($inputName)) {
                    $dataPerbaikan[$column] = $request->input($inputName);
                }
            }

            if (! empty($dataPerbaikan)) {
                $application->update($dataPerbaikan);
            }

            // Kembalikan ke antrian review agar admin bisa meninjau ulang
            $oldStatus = $application->status;
            $application->update([
                'status' => 'menunggu_review',
                'status_reason' => null,
            ]);

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'old_status' => $oldStatus,
                'new_status' => 'menunggu_review',
                'reason' => 'Berkas dan data pendaftaran telah diperbarui oleh wali.',
                'changed_by' => null,
            ]);
        });

        return redirect()
            ->route('cek-status.result', $application->registration_number)
            ->with('success', 'Berkas dan data pendaftaran berhasil diperbarui. Admin akan meninjau kembali pendaftaran Anda.');
    }

    /**
     * Store payment submission (optional bukti transfer).
     */
    public function store(PendaftaranPembayaranRequest $request, string $kode): RedirectResponse
    {
        $application = Application::where('registration_number', $kode)->firstOrFail();

        if ($application->status !== 'diterima') {
            abort(403, 'Pendaftaran belum disetujui admin.');
        }
        if ($application->payment_status === 'lunas') {
            abort(403, 'Pembayaran sudah lunas.');
        }

        $data = [
            'payment_status' => 'menunggu_verifikasi',
        ];

        if ($request->hasFile('bukti_transfer')) {
            $path = $request->file('bukti_transfer')->store('applications/payment-proofs', 'public');
            $data['payment_proof_path'] = $path;
        }

        $application->update($data);

        return redirect()->route('pendaftaran.bayar', $kode)
            ->with('success', 'Bukti pembayaran telah dikirim. Silakan tunggu verifikasi admin.');
    }
}
