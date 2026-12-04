<?php

namespace App\Services;

use App\Models\QualifixTicket;

class AdminLaporanQualifixService
{
    /**
     * Label status pada laporan dipetakan ke nilai kolom qualifix_tickets.status.
     *
     * @var array<string, string>
     */
    private const STATUS_MAP = [
        'menunggu' => 'menunggu_tentor',
        'menunggu_tentor' => 'menunggu_tentor',
        'dibahas' => 'sedang_dibahas',
        'sedang_dibahas' => 'sedang_dibahas',
        'selesai' => 'selesai',
    ];

    /**
     * Label tampilan untuk setiap nilai status tiket.
     *
     * @var array<string, string>
     */
    private const STATUS_LABEL = [
        'menunggu_tentor' => 'Menunggu',
        'sedang_dibahas' => 'Dibahas',
        'selesai' => 'Selesai',
    ];

    public function rekap(?string $startDate = null, ?string $endDate = null, ?string $status = null): array
    {
        $statusFilter = $status !== null && $status !== ''
            ? (self::STATUS_MAP[strtolower($status)] ?? $status)
            : null;

        $query = QualifixTicket::with(['student', 'subject', 'classGroup', 'staff'])

            ->when($startDate, fn ($q) => $q->whereDate('submitted_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('submitted_at', '<=', $endDate))
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter));

        $tiket = $query->get();

        $total = $tiket->count();
        $menunggu = $tiket->where('status', 'menunggu_tentor')->count();
        $dibahas = $tiket->where('status', 'sedang_dibahas')->count();
        $selesai = $tiket->where('status', 'selesai')->count();

        $data = $tiket->map(function ($ticket) {
            $student = $ticket->student;
            $subject = $ticket->subject;
            $classGroup = $ticket->classGroup;
            $tentor = $ticket->staff->first();

            return [
                'tanggal' => $ticket->submitted_at?->format('d/m/Y H:i') ?? '-',
                'nis' => $student?->nis ?? '-',
                'nama_siswa' => $student?->full_name ?? '-',
                'kelas' => $classGroup?->code ?? '-',
                'mata_pelajaran' => $subject?->name ?? '-',
                'status' => self::STATUS_LABEL[$ticket->status] ?? ucfirst((string) $ticket->status),
                'dicatat_oleh' => $tentor?->full_name_with_title ?? '-',
            ];
        })->toArray();

        return [
            'summary' => [
                'total' => (int) $total,
                'menunggu' => (int) $menunggu,
                'dibahas' => (int) $dibahas,
                'selesai' => (int) $selesai,
                'rate_menunggu' => $total > 0 ? round($menunggu / $total * 100, 1) : 0,
            ],
            'data' => $data,
        ];
    }

    public function exportData(?string $startDate = null, ?string $endDate = null, ?string $status = null): array
    {
        return $this->rekap($startDate, $endDate, $status)['data'];
    }
}
