<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQualifixTicketRequest;
use App\Models\File;
use App\Models\Material;
use App\Models\QualifixAttachment;
use App\Models\QualifixTicket;
use App\Models\Subject;
use App\Services\QualifixService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function __construct(private readonly QualifixService $qualifixService) {}

    public function materi(Request $request): View
    {
        $student = $request->user()->student;
        $classGroupIds = $student?->enrollments()
            ->where('status', 'aktif')
            ->pluck('class_group_id')
            ?? collect();
        $classGroup = $student?->enrollments()->where('status', 'aktif')->first()?->classGroup;

        $materials = Material::query()
            ->with(['subject', 'file', 'uploader'])
            ->published()
            ->whereHas(
                'classGroups',
                fn ($q) => $q->whereIn('class_groups.id', $classGroupIds),
            )
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('siswa.materi', compact('materials'));
    }

    /**
     * Unduh berkas modul sesuai hak akses siswa pada materi tersebut.
     */
    public function unduhMateri(Request $request, Material $materi): StreamedResponse
    {
        $student = $request->user()->student;

        abort_if($student === null, 403, 'Akun ini belum terhubung ke data siswa.');
        abort_if($materi->status !== 'terbit', 404);

        $classGroupIds = $student->enrollments()
            ->where('status', 'aktif')
            ->pluck('class_group_id');

        abort_unless(
            $materi->classGroups()->whereIn('class_groups.id', $classGroupIds)->exists(),
            403,
            'Materi ini tidak ditujukan untuk kelasmu.'
        );

        abort_unless(
            $materi->allow_download,
            403,
            'Materi ini hanya dapat dibaca secara online.'
        );

        $file = $materi->file;

        abort_if(
            $file === null || ! Storage::disk('local')->exists($file->path),
            404,
            'Berkas modul tidak ditemukan.'
        );

        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    public function qualifix(Request $request): View
    {
        $student = $request->user()->student;
        $studentId = $student?->id;

        $statusFilter = $request->query('status', 'semua'); // semua | menunggu | dijawab | selesai
        $search = trim((string) $request->query('q', ''));

        $dbStatus = [
            'menunggu' => 'menunggu_tentor',
            'dijawab' => 'sedang_dibahas',
            'selesai' => 'selesai',
        ];

        // Base query: semua tiket milik siswa (digunakan untuk statistik, tidak difilter status)
        $tickets = $studentId !== null
            ? QualifixTicket::query()->where('student_id', $studentId)
            : QualifixTicket::query()->whereRaw('1=0');

        $stats = [
            ['label' => 'Total Diajukan', 'value' => (clone $tickets)->count(), 'unit' => 'Soal', 'icon' => 'file', 'tone' => 'bg-bark-100 text-bark-600', 'active' => false],
            ['label' => 'Menunggu Jawaban', 'value' => (clone $tickets)->whereIn('status', ['menunggu_tentor', 'sedang_dibahas'])->count(), 'unit' => 'Pertanyaan', 'icon' => 'clock', 'tone' => 'bg-ember-100 text-ember-600', 'active' => false],
            ['label' => 'Sudah Dijawab', 'value' => (clone $tickets)->where('status', 'sedang_dibahas')->count(), 'unit' => 'Tersedia', 'icon' => 'message-circle', 'tone' => 'bg-bark-100 text-bark-600', 'active' => false],
            ['label' => 'Selesai / Dipahami', 'value' => (clone $tickets)->where('status', 'selesai')->count(), 'unit' => 'Arsip', 'icon' => 'check-circle', 'tone' => 'bg-emerald-50 text-emerald-600', 'active' => false],
        ];

        // Query untuk daftar (diterapkan filter status dan pencarian)
        $daftar = clone $tickets;
        if ($statusFilter !== 'semua') {
            $daftar->where('status', $dbStatus[$statusFilter] ?? $statusFilter);
        }
        if ($search !== '') {
            $keyword = '%'.$search.'%';
            $daftar->where(function ($query) use ($keyword) {
                $query->where('ticket_number', 'like', $keyword)
                    ->orWhere('title', 'like', $keyword)
                    ->orWhere('question', 'like', $keyword);
            });
        }

        $filters = ['status' => $statusFilter, 'q' => $search];

        $tabs = [
            ['label' => 'Semua', 'count' => $stats[0]['value'], 'active' => $statusFilter === 'semua', 'url' => $this->qualifixTabUrl($filters, 'semua')],
            ['label' => 'Menunggu', 'count' => $stats[1]['value'], 'active' => $statusFilter === 'menunggu', 'url' => $this->qualifixTabUrl($filters, 'menunggu')],
            ['label' => 'Dijawab', 'count' => $stats[2]['value'], 'active' => $statusFilter === 'dijawab', 'url' => $this->qualifixTabUrl($filters, 'dijawab')],
            ['label' => 'Selesai', 'count' => $stats[3]['value'], 'active' => $statusFilter === 'selesai', 'url' => $this->qualifixTabUrl($filters, 'selesai')],
        ];

        $soal = $daftar->with(['subject', 'student'])->orderByDesc('created_at')->paginate(10)->withQueryString();

        $subjects = Subject::orderBy('name')->get();

        return view('siswa.qualifix', compact('stats', 'tabs', 'soal', 'subjects', 'filters', 'statusFilter', 'search'));
    }

    /**
     * Bangun URL tab filter yang mempertahankan parameter filter lain (status, q).
     */
    private function qualifixTabUrl(array $filters, string $statusKey): string
    {
        $query = array_filter(array_merge($filters, ['status' => $statusKey, 'page' => null]));

        return route('siswa.qualifix').'?'.http_build_query($query);
    }

    /**
     * Ajukan pertanyaan / tugas PR baru (Klinik PR) oleh siswa.
     */
    public function storeQualifix(StoreQualifixTicketRequest $request): RedirectResponse
    {
        $student = $request->user()->student;

        abort_if($student === null, 403, 'Akun ini belum terhubung ke data siswa.');

        $validated = $request->validated();

        // Gunakan kelas aktif siswa sebagai class_group jika tidak dikirim dari formulir.
        $classGroupId = $validated['class_group_id'] ?? $student->enrollments()
            ->where('status', 'aktif')
            ->pluck('class_group_id')
            ->first();

        $fileIds = [];
        foreach ($request->file('files') ?? [] as $berkas) {
            $file = $this->simpanBerkas($berkas);
            $fileIds[] = $file->id;
        }

        $this->qualifixService->createTicket(array_merge($validated, [
            'student_id' => $student->id,
            'class_group_id' => $classGroupId,
            'file_ids' => $fileIds,
        ]));

        return redirect()->route('siswa.qualifix')
            ->with('sukses', 'Pertanyaan PR berhasil dikirim dan telah masuk ke antrean Master Tutor.');
    }

    /**
     * Simpan berkas unggahan dan catat ke tabel files.
     */
    private function simpanBerkas($berkas): File
    {
        $path = $berkas->store('qualifix', 'local');

        return File::create([
            'original_name' => $berkas->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $berkas->getMimeType(),
            'size_bytes' => $berkas->getSize(),
            'uploaded_by' => auth()->id(),
        ]);
    }

    /**
     * Tampilkan detail satu tiket Qualifix milik siswa beserta jawaban tentor.
     */
    public function showQualifix(Request $request, QualifixTicket $ticket): View
    {
        $student = $request->user()->student;

        abort_if(
            $student === null || $ticket->student_id !== $student->id,
            403,
            'Kamu hanya dapat melihat pertanyaan Qualifix milikmu sendiri.'
        );

        $ticket->load([
            'subject',
            'classGroup',
            'staff',
            'attachments.file',
            'answers' => fn ($query) => $query->orderBy('sent_at'),
            'answers.staff',
            'answers.attachments.file',
            'messages' => fn ($query) => $query->oldest(),
        ]);

        return view('siswa.detail-qualifix', [
            'ticket' => $ticket,
            'jawaban' => $ticket->answers,
        ]);
    }

    /**
     * Kirim pesan lanjutan dari siswa selama pembahasan masih berjalan.
     */
    public function kirimPesanQualifix(Request $request, QualifixTicket $ticket): RedirectResponse
    {
        $student = $request->user()->student;

        abort_if(
            $student === null || $ticket->student_id !== $student->id,
            403,
            'Kamu hanya dapat mengirim pesan pada pertanyaan Qualifix milikmu sendiri.'
        );

        abort_unless(
            $ticket->status === 'sedang_dibahas',
            403,
            'Pembahasan sudah ditutup sehingga pesan lanjutan tidak dapat dikirim.'
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Tulis pesan atau pertanyaan lanjutan terlebih dahulu.',
        ]);

        $ticket->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('siswa.qualifix.show', $ticket->id)
            ->with('sukses', 'Pesan lanjutan terkirim ke Master Tutor.');
    }

    /**
     * Tandai tiket sudah dipahami siswa sehingga pembahasan ditutup.
     */
    public function tandaiPaham(Request $request, QualifixTicket $ticket): RedirectResponse
    {
        $student = $request->user()->student;

        abort_if(
            $student === null || $ticket->student_id !== $student->id,
            403,
            'Kamu hanya dapat menutup pertanyaan Qualifix milikmu sendiri.'
        );

        abort_unless(
            $ticket->status === 'sedang_dibahas',
            403,
            'Hanya tiket yang sedang dibahas yang dapat ditandai sudah dipahami.'
        );

        $this->qualifixService->resolve($ticket);

        return redirect()->route('siswa.qualifix.show', $ticket->id)
            ->with('sukses', 'Terima kasih! Tiket ini ditandai sudah dipahami dan ditutup.');
    }

    /**
     * Tampilkan berkas lampiran tiket/jawaban milik siswa ini.
     */
    public function lihatBerkasQualifix(Request $request, File $file): Response
    {
        $student = $request->user()->student;

        abort_if($student === null, 403, 'Akun ini belum terhubung ke data siswa.');

        $dimilikiSiswa = QualifixAttachment::query()
            ->where('file_id', $file->id)
            ->whereHas('ticket', fn ($query) => $query->where('student_id', $student->id))
            ->exists();

        abort_unless($dimilikiSiswa, 403, 'Berkas ini bukan bagian dari pertanyaanmu.');
        abort_if(! Storage::disk('local')->exists($file->path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('local')->response($file->path, $file->original_name);
    }
}
