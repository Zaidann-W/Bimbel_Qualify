<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminLaporanPendaftaranService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanPendaftaranController extends Controller
{
    public function __construct(private readonly AdminLaporanPendaftaranService $service) {}

    /**
     * Tampilkan halaman laporan pendaftaran.
     */
    public function index(Request $request): View
    {
        $data = $this->service->rekap(
            $request->query('start_date'),
            $request->query('end_date'),
        );
        $data['classGroups'] = $this->service->getClassGroups();
        $data['request'] = $request;

        return view('admin.laporan-pendaftaran', $data);
    }

    /**
     * Ekspor laporan pendaftaran ke CSV atau PDF.
     */
    public function export(Request $request): StreamedResponse
    {
        $format = $request->query('format', 'csv');
        $rekap = $this->service->rekap(
            $request->query('start_date'),
            $request->query('end_date'),
        );
        $data = $rekap['data'];

        $filename = 'laporan-pendaftaran-'.now()->format('Ymd-His').($format === 'pdf' ? '.pdf' : '.'.$format);

        if ($format === 'pdf') {
            return $this->exportAsPdf($rekap, $filename);
        }

        return response()->streamDownload(function () use ($data, $format): void {
            $out = fopen('php://output', 'w');

            if ($format === 'csv') {
                fputcsv($out, [
                    'Tanggal', 'Nama Siswa', 'NIS / NISN', 'Kelas', 'Status',
                    'Dicatat Oleh', 'Tanggal Daftar',
                ]);

                foreach ($data as $row) {
                    fputcsv($out, [
                        $row['tanggal'] ?? '',
                        $row['nama_siswa'] ?? '',
                        $row['nis'] ?? '',
                        $row['kelas'] ?? '',
                        $row['status'] ?? '',
                        $row['dicatat_oleh'] ?? '',
                        $row['tanggal_daftar'] ?? '',
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => $format === 'csv' ? 'text/csv' : 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * Ekspor laporan pendaftaran sebagai PDF menggunakan DomPDF.
     * Summary diambil langsung dari service agar konsisten dengan tampilan.
     */
    protected function exportAsPdf(array $rekap, string $filename): StreamedResponse
    {
        $pdfData = [
            'summary' => $rekap['summary'],
            'rows' => $rekap['data'],
        ];

        $pdf = Pdf::loadView('admin.laporan-pendaftaran-pdf', ['data' => $pdfData]);

        return response()->streamDownload(function () use ($pdf): void {
            echo $pdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
