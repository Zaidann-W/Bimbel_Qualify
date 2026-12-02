<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaturanWebsiteController extends Controller
{
    /**
     * Tampilkan halaman pengaturan website publik (hanya manajemen testimoni).
     */
    public function index(): View
    {
        return view('admin.pengaturan-website', [
            'testimoni' => Testimonial::orderBy('id')->get()->map(fn (Testimonial $t): array => [
                'id' => $t->id,
                'inisial' => $t->inisial,
                'avatar' => $t->avatar,
                'nama' => $t->nama,
                'meta' => $t->meta,
                'rating' => $t->rating,
                'kutipan' => $t->kutipan,
                'kategori' => $t->kategori,
                'tayang' => (bool) $t->tayang,
            ])->all(),
        ]);
    }

    /**
     * Simpan manajemen testimoni siswa & wali murid.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'testimoni' => 'nullable|array',
            'testimoni.*.id' => 'nullable|integer',
            'testimoni.*.nama' => 'required|string|max:100',
            'testimoni.*.meta' => 'nullable|string|max:200',
            'testimoni.*.rating' => 'required|integer|between:1,5',
            'testimoni.*.kutipan' => 'required|string|max:1000',
            'testimoni.*.kategori' => 'required|string|in:Siswa Sukses,Wali Murid',
            'testimoni.*.tayang' => 'nullable|boolean',
            'testimoni_hapus' => 'nullable|array',
            'testimoni_hapus.*' => 'integer',
        ], [
            'testimoni.*.nama.required' => 'Nama testimoni wajib diisi.',
            'testimoni.*.kutipan.required' => 'Kutipan testimoni wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($validated): void {
                foreach ($validated['testimoni_hapus'] ?? [] as $id) {
                    Testimonial::whereKey($id)->delete();
                }

                foreach ($validated['testimoni'] ?? [] as $data) {
                    $this->simpanTestimoni($data);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        return back()->with('success', 'Perubahan testimoni berhasil disimpan dan langsung tampil di website publik.');
    }

    /**
     * Toggle status tayang testimoni secara instan (tanpa perlu klik simpan).
     */
    public function toggleTayang(Request $request, Testimonial $testimoni): JsonResponse
    {
        $request->validate([
            'tayang' => 'required|boolean',
        ]);

        $testimoni->update(['tayang' => (bool) $request->tayang]);

        return response()->json([
            'success' => true,
            'tayang' => $testimoni->tayang,
            'pesan' => $testimoni->tayang
                ? 'Testimoni sudah ditampilkan di website.'
                : 'Testimoni sudah disembunyikan dari website.',
        ]);
    }

    /**
     * Simpan satu testimoni: perbarui bila ada id, buat baru bila belum ada.
     */
    private function simpanTestimoni(array $data): void
    {
        $ada = isset($data['id']) ? Testimonial::find($data['id']) : null;

        $isi = [
            'inisial' => $this->inisialDari($data['nama']),
            'nama' => $data['nama'],
            'meta' => $data['meta'] ?? '',
            'rating' => (int) $data['rating'],
            'kutipan' => $data['kutipan'],
            'kategori' => $data['kategori'],
            'tayang' => (bool) ($data['tayang'] ?? true),
        ];

        if ($ada !== null) {
            $ada->update($isi);

            return;
        }

        Testimonial::create($isi + [
            'avatar' => $data['kategori'] === 'Wali Murid' ? 'bg-espresso text-white' : 'bg-palegold text-espresso',
            'diinput' => now()->toDateString(),
            'ekstra' => false,
        ]);
    }

    /**
     * Ambil dua huruf awal dari dua kata pertama nama, contoh: "Nabila Amanda" → "NA".
     */
    private function inisialDari(string $nama): string
    {
        $kata = array_values(array_filter(preg_split('/\s+/', trim($nama))));

        $inisial = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1));
        $inisial .= mb_strtoupper(mb_substr($kata[1] ?? '', 0, 1));

        return $inisial !== '' ? $inisial : '??';
    }
}
