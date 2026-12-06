<?php

namespace App\Services;

use App\Models\Application;

class AdminLaporanPendaftaranService
{
    /**
     * Label status pendaftaran yang dipakai pada tampilan laporan.
     *
     * @var array<string, string>
     */
    private const STATUS_LABEL = [
        'menunggu_review' => 'Menunggu Review',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
        'batal' => 'Batal',
    ];

    public function rekap(?string $startDate = null, ?string $endDate = null): array
    {
        $applications = Application::with(['statusHistories.changedBy', 'student'])
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $applications->count();

        $data = $applications->map(function ($application) {
            $kelas = trim($application->education_level.' '.$application->school_grade.' '.$application->major);

            return [
                'tanggal' => $application->created_at?->format('d/m/Y H:i') ?? '-',
                'nama_siswa' => $application->full_name ?: '-',
                'nis' => $application->student?->nis ?? $application->nisn ?? '-',
                'kelas' => $kelas !== '' ? $kelas : '-',
                'status' => self::STATUS_LABEL[$application->status] ?? ucfirst((string) $application->status),
                'dicatat_oleh' => $application->statusHistories->sortByDesc('id')->first()?->changedBy?->name ?? '-',
                'tanggal_daftar' => $application->created_at?->format('d/m/Y') ?? '-',
            ];
        })->toArray();

        return [
            'summary' => [
                'total' => (int) $total,
                'menunggu_review' => (int) $applications->where('status', 'menunggu_review')->count(),
                'perlu_perbaikan' => (int) $applications->where('status', 'perlu_perbaikan')->count(),
                'diterima' => (int) $applications->where('status', 'diterima')->count(),
                'ditolak' => (int) $applications->where('status', 'ditolak')->count(),
                'batal' => (int) $applications->where('status', 'batal')->count(),
            ],
            'data' => $data,
        ];
    }

    public function exportData(?string $startDate = null, ?string $endDate = null): array
    {
        return $this->rekap($startDate, $endDate)['data'];
    }
}
