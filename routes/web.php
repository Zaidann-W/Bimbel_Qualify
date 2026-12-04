<?php

use App\Http\Controllers\Admin\AbsensiJadwalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataSiswaController;
use App\Http\Controllers\Admin\IzinController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\LaporanPendaftaranController;
use App\Http\Controllers\Admin\LaporanPengaturanController;
use App\Http\Controllers\Admin\LaporanPresensiController;
use App\Http\Controllers\Admin\LaporanQualifixController;
use App\Http\Controllers\Admin\ManajemenJadwalController;
use App\Http\Controllers\Admin\ManajemenMateriController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PengaturanWebsiteController;
use App\Http\Controllers\Admin\QualifixController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegistrasiController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Ortu\DashboardController as OrtuDashboardController;
use App\Http\Controllers\Ortu\KehadiranController as OrtuKehadiranController;
use App\Http\Controllers\Ortu\PembayaranController as OrtuPembayaranController;
use App\Http\Controllers\Ortu\ProfilController as OrtuProfilController;
use App\Http\Controllers\Ortu\XenditInvoiceController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\LaporanAbsensiController;
use App\Http\Controllers\Owner\PemantauanMateriController;
use App\Http\Controllers\Owner\PengaturanWebsiteController as OwnerPengaturanWebsiteController;
use App\Http\Controllers\PendaftaranBuatAkunController;
use App\Http\Controllers\PendaftaranPembayaranController;
use App\Http\Controllers\StatusCekController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\SessionController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Tentor\AbsensiController;
use App\Http\Controllers\Tentor\TentorDashboardController;
use App\Http\Controllers\Tentor\TentorMateriController;
use App\Http\Controllers\Tentor\TentorQualifixController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\XenditWebhookController;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest only)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome', [
        'testimoni' => Testimonial::where('tayang', true)->orderBy('id')->get(),
    ]);
})->name('home');

Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.simpan');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran');
    Route::get('/pendaftaran/{kode}', [PendaftaranController::class, 'show'])->name('pendaftaran.detail');
    Route::get('/pendaftaran/{kode}/dokumen/{dokumen}', [PendaftaranController::class, 'showDocument'])->name('pendaftaran.dokumen');

    Route::patch('/pendaftaran/{kode}/status', [PendaftaranController::class, 'updateStatus'])->name('pendaftaran.status');
    Route::patch('/pendaftaran/{kode}/pembayaran', [PendaftaranController::class, 'updatePembayaran'])->name('pendaftaran.pembayaran');
    Route::post('/pendaftaran/{kode}/link-pembayaran', [PendaftaranController::class, 'generateXenditLink'])->name('pendaftaran.link-pembayaran');
    Route::patch('/pendaftaran/{kode}/email', [PendaftaranController::class, 'updateEmail'])->name('pendaftaran.email');

    Route::get('/data-siswa', [DataSiswaController::class, 'index'])->name('dataSiswa');
    Route::get('/data-siswa/create', [DataSiswaController::class, 'create'])->name('dataSiswa.create');
    Route::post('/data-siswa', [DataSiswaController::class, 'store'])->name('dataSiswa.store');
    Route::get('/data-siswa/{student}', [DataSiswaController::class, 'show'])->name('dataSiswa.show');
    Route::get('/data-siswa/{student}/edit', [DataSiswaController::class, 'edit'])->name('dataSiswa.edit');
    Route::put('/data-siswa/{student}', [DataSiswaController::class, 'update'])->name('dataSiswa.update');
    Route::delete('/data-siswa/{student}', [DataSiswaController::class, 'destroy'])->name('dataSiswa.destroy');

    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas');
    Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::get('/kelas/{classGroup}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::put('/kelas/{classGroup}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{classGroup}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    Route::get('/manajemen-materi', [ManajemenMateriController::class, 'index'])->name('manajemenMateri');
    Route::post('/manajemen-materi', [ManajemenMateriController::class, 'store'])->name('manajemenMateri.store');
    Route::get('/manajemen-materi/{materi}/edit', [ManajemenMateriController::class, 'edit'])
        ->whereNumber('materi')
        ->name('manajemenMateri.edit');
    Route::put('/manajemen-materi/{materi}', [ManajemenMateriController::class, 'update'])->name('manajemenMateri.update');
    Route::delete('/manajemen-materi/{materi}', [ManajemenMateriController::class, 'destroy'])->name('manajemenMateri.destroy');

    Route::get('/absensi-jadwal', [AbsensiJadwalController::class, 'index'])->name('absensiJadwal');
    Route::post('/absensi-jadwal/generate-hari', [AbsensiJadwalController::class, 'storeGenerateHari'])->name('absensiJadwal.generate.hari');
    Route::patch('/izin/{leaveRequest}', [IzinController::class, 'update'])->name('izin.update');

    Route::get('/manajemen-jadwal', [ManajemenJadwalController::class, 'index'])->name('manajemenJadwal');

    Route::get('/manajemen-jadwal/aturan/create', [ManajemenJadwalController::class, 'createAturan'])->name('manajemenJadwal.aturan.create');
    Route::post('/manajemen-jadwal/aturan', [ManajemenJadwalController::class, 'storeAturan'])->name('manajemenJadwal.aturan.store');
    Route::get('/manajemen-jadwal/aturan/{scheduleRule}/edit', [ManajemenJadwalController::class, 'editAturan'])->name('manajemenJadwal.aturan.edit');
    Route::put('/manajemen-jadwal/aturan/{scheduleRule}', [ManajemenJadwalController::class, 'updateAturan'])->name('manajemenJadwal.aturan.update');
    Route::delete('/manajemen-jadwal/aturan/{scheduleRule}', [ManajemenJadwalController::class, 'destroyAturan'])->name('manajemenJadwal.aturan.destroy');

    Route::post('/manajemen-jadwal/aturan-sesi', [ManajemenJadwalController::class, 'storeAturanDanSesi'])->name('manajemenJadwal.aturan.sesi');
    Route::get('/manajemen-jadwal/sesi/{classSession}/edit', [ManajemenJadwalController::class, 'editSesi'])->name('manajemenJadwal.sesi.edit');
    Route::put('/manajemen-jadwal/sesi/{classSession}', [ManajemenJadwalController::class, 'updateSesi'])->name('manajemenJadwal.sesi.update');
    Route::post('/manajemen-jadwal/sesi/{classSession}/batalkan', [ManajemenJadwalController::class, 'batalkanSesi'])->name('manajemenJadwal.sesi.batalkan');

    Route::post('/manajemen-jadwal/ruang', [ManajemenJadwalController::class, 'storeRuang'])->name('manajemenJadwal.ruang.store');
    Route::put('/manajemen-jadwal/ruang/{room}', [ManajemenJadwalController::class, 'updateRuang'])->name('manajemenJadwal.ruang.update');
    Route::delete('/manajemen-jadwal/ruang/{room}', [ManajemenJadwalController::class, 'destroyRuang'])->name('manajemenJadwal.ruang.destroy');

    Route::get('/qualifix', [QualifixController::class, 'index'])->name('qualifix');
    Route::post('/qualifix/{ticket}/tugaskan', [QualifixController::class, 'assign'])->name('qualifix.assign');
    Route::patch('/qualifix/{ticket}/status', [QualifixController::class, 'updateStatus'])->name('qualifix.status');

    Route::get('/laporan-pengaturan', [LaporanPengaturanController::class, 'index'])->name('laporanPengaturan');

    Route::get('/laporan-presensi', [LaporanPresensiController::class, 'index'])->name('laporanPresensi');
    Route::get('/laporan-presensi/export', [LaporanPresensiController::class, 'export'])->name('laporanPresensi.export');

    Route::get('/laporan-pendaftaran', [LaporanPendaftaranController::class, 'index'])->name('laporanPendaftaran');
    Route::get('/laporan-pendaftaran/export', [LaporanPendaftaranController::class, 'export'])->name('laporanPendaftaran.export');

    Route::get('/laporan-qualifix', [LaporanQualifixController::class, 'index'])->name('laporanQualifix');
    Route::get('/laporan-qualifix/export', [LaporanQualifixController::class, 'export'])->name('laporanQualifix.export');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/pengaturan-website', [PengaturanWebsiteController::class, 'index'])->name('pengaturanWebsite');
    Route::post('/pengaturan-website', [PengaturanWebsiteController::class, 'update'])->name('pengaturanWebsite.update');
    Route::patch('/pengaturan-website/testimoni/{testimoni}/tayang', [PengaturanWebsiteController::class, 'toggleTayang'])->name('pengaturanWebsite.toggleTayang');
});

Route::get('/registrasi', [RegistrasiController::class, 'create'])
    ->name('registrasi');

Route::post('/registrasi', [RegistrasiController::class, 'store'])
    ->name('registrasi.simpan');

Route::get('/registrasi/konfirmasi', [RegistrasiController::class, 'konfirmasi'])
    ->name('registrasi.konfirmasi');

// Public application status check
Route::get('/cek-status', [StatusCekController::class, 'show'])->name('cek.status');
Route::post('/cek-status', [StatusCekController::class, 'check'])->name('cek.status.check');
Route::get('/cek-status/{registrationNumber}', [StatusCekController::class, 'result'])
    ->name('cek-status.result');

// Payment & account creation after admin approval
Route::get('/pendaftaran/{kode}/bayar', [PendaftaranPembayaranController::class, 'show'])
    ->name('pendaftaran.bayar');
Route::post('/pendaftaran/{kode}/bayar', [PendaftaranPembayaranController::class, 'store'])
    ->name('pendaftaran.bayar.simpan');
Route::get('/pendaftaran/{kode}/buat-akun', [PendaftaranBuatAkunController::class, 'show'])
    ->name('pendaftaran.buatAkun');
Route::post('/pendaftaran/{kode}/buat-akun', [PendaftaranBuatAkunController::class, 'store'])
    ->name('pendaftaran.buatAkun.simpan');
Route::get('/pendaftaran/{kode}/status', [PendaftaranBuatAkunController::class, 'status'])
    ->name('pendaftaran.status');
Route::get('/pendaftaran/{kode}/berhasil', [PendaftaranBuatAkunController::class, 'berhasil'])
    ->name('pendaftaran.berhasil');

// Document re-upload for applications needing revision
Route::get('/pendaftaran/{kode}/perbaiki-berkas', [PendaftaranPembayaranController::class, 'editDocuments'])
    ->name('pendaftaran.edit-documents');
Route::post('/pendaftaran/{kode}/perbaiki-berkas', [PendaftaranPembayaranController::class, 'updateDocuments'])
    ->name('pendaftaran.update-documents');

// Login routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.simpan');

    // Password reset routes
    Route::get('/lupa-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    // Tentor routes
    Route::prefix('tentor')->name('tentor.')->middleware('role:tentor')->group(function () {
        Route::get('/', [TentorDashboardController::class, 'index'])->name('dashboard');

        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
        Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::post('/absensi/check-in', [AbsensiController::class, 'checkIn'])->name('absensi.check-in');
        Route::post('/absensi/check-out', [AbsensiController::class, 'checkOut'])->name('absensi.check-out');

        Route::get('/qualifix', [TentorQualifixController::class, 'index'])->name('qualifix');
        Route::post('/qualifix/{ticket}/jawab', [TentorQualifixController::class, 'answer'])->name('qualifix.answer');
        Route::put('/qualifix/jawaban/{answer}', [TentorQualifixController::class, 'updateAnswer'])->name('qualifix.answer.update');
        Route::post('/qualifix/{ticket}/ambil', [TentorQualifixController::class, 'claim'])->name('qualifix.claim');
        Route::patch('/qualifix/{ticket}/selesai', [TentorQualifixController::class, 'resolve'])->name('qualifix.resolve');
        Route::get('/qualifix/file/{file}', [TentorQualifixController::class, 'downloadFile'])->name('qualifix.file');

        Route::get('/materi', [TentorMateriController::class, 'index'])->name('materi');
        Route::get('/materi/{material}/buka', [TentorMateriController::class, 'buka'])->name('materi.buka');
        Route::get('/materi/{material}/unduh', [TentorMateriController::class, 'buka'])->name('materi.unduh');
    });

    // Siswa routes
    Route::prefix('siswa')->name('siswa.')->middleware('role:siswa')->group(function () {
        Route::get('/', [StudentDashboardController::class, 'index'])->name('dashboard');

        Route::get('/jadwal/detail', [SessionController::class, 'schedule'])->name('jadwal.detail');

        Route::get('/jadwal/{studySession}', [SessionController::class, 'show'])
            ->whereNumber('studySession')
            ->name('jadwal.show');

        Route::get('/jadwal', [SessionController::class, 'current'])->name('jadwal');

        Route::get('/materi', [StudentController::class, 'materi'])->name('materi');

        Route::get('/materi/{materi}/unduh', [StudentController::class, 'unduhMateri'])
            ->whereNumber('materi')
            ->name('materi.unduh');

        Route::get('/qualifix', [StudentController::class, 'qualifix'])->name('qualifix');
        Route::post('/qualifix', [StudentController::class, 'storeQualifix'])->name('qualifix.store');
        Route::get('/qualifix/file/{file}', [StudentController::class, 'lihatBerkasQualifix'])->whereNumber('file')->name('qualifix.file');
        Route::get('/qualifix/{ticket}', [StudentController::class, 'showQualifix'])->whereNumber('ticket')->name('qualifix.show');
        Route::post('/qualifix/{ticket}/paham', [StudentController::class, 'tandaiPaham'])->whereNumber('ticket')->name('qualifix.paham');
        Route::post('/qualifix/{ticket}/pesan', [StudentController::class, 'kirimPesanQualifix'])->whereNumber('ticket')->name('qualifix.pesan');

    });

    // Owner routes
    Route::prefix('owner')->name('owner.')->middleware('role:owner')->group(function () {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan-keuangan', [OwnerDashboardController::class, 'laporanKeuangan'])->name('laporanKeuangan');

        Route::get('/laporan-absensi', [LaporanAbsensiController::class, 'index'])->name('laporanAbsensi');

        Route::get('/pemantauan-materi', [PemantauanMateriController::class, 'index'])->name('pemantauanMateri');

        Route::get('/pengaturan-website', [OwnerPengaturanWebsiteController::class, 'index'])->name('pengaturanWebsite');

        Route::post('/pengaturan-website', [OwnerPengaturanWebsiteController::class, 'update'])->name('pengaturanWebsite.update');
    });

    // Manager routes
    Route::prefix('manager')->name('manager.')->middleware('role:manager')->group(function () {
        Route::get('/', function () {
            return view('manager.dashboard');
        })->name('dashboard');

        Route::get('/keuangan-bulanan', function () {
            return view('manager.keuangan-bulanan');
        })->name('keuanganBulanan');

        Route::get('/pemantauan-materi', function () {
            return view('manager.pemantauan-materi');
        })->name('pemantauanMateri');

        Route::get('/profil', function () {
            return view('manager.profil');
        })->name('profil');

        Route::post('/profil', function () {
            return view('manager.profil');
        })->name('profilSimpan');
    });

    // Ortu (Wali) routes
    Route::prefix('ortu')->name('ortu.')->middleware('role:ortu')->group(function () {
        Route::get('/', [OrtuDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kehadiran', [OrtuKehadiranController::class, 'index'])->name('kehadiran');

        Route::get('/pembayaran', [OrtuPembayaranController::class, 'index'])->name('pembayaran');

        Route::post('/pembayaran/xendit/invoice', [XenditInvoiceController::class, 'store'])->name('pembayaran.xendit.invoice');

        Route::get('/profil', [OrtuProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [OrtuProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [OrtuProfilController::class, 'updatePassword'])->name('profil.password');
    });

    // Wali routes (alias untuk role ortu, supaya URL dan named route 'wali.*' tetap bisa diakses)
    Route::prefix('wali')->name('wali.')->middleware('role:ortu')->group(function () {
        Route::get('/', [OrtuDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kehadiran', [OrtuKehadiranController::class, 'index'])->name('kehadiran');

        Route::get('/pembayaran', [OrtuPembayaranController::class, 'index'])->name('pembayaran');

        Route::post('/pembayaran/xendit/invoice', [XenditInvoiceController::class, 'store'])->name('pembayaran.xendit.invoice');

        Route::get('/profil', [OrtuProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [OrtuProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [OrtuProfilController::class, 'updatePassword'])->name('profil.password');
    });
});

Route::post('/webhook/xendit', [XenditWebhookController::class, 'handle'])->name('webhook.xendit');
