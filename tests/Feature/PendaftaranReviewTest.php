<?php

use App\Models\AcademicPeriod;
use App\Models\AdmissionBatch;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationStatusHistory;
use App\Models\ClassGroup;
use App\Models\File;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\StudyShift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
    $this->manager = User::factory()->create(['role' => 'manager', 'status' => 'aktif']);
    $this->tentor = User::factory()->create(['role' => 'tentor', 'status' => 'aktif']);
    $this->siswa = User::factory()->create(['role' => 'siswa', 'status' => 'aktif']);
    $this->ortu = User::factory()->create(['role' => 'ortu', 'status' => 'aktif']);

    $this->period = AcademicPeriod::create([
        'academic_year' => '2025/2026',
        'semester' => 'ganjil',
        'starts_on' => now()->subMonths(3),
        'ends_on' => now()->addMonths(3),
        'is_active' => true,
    ]);

    $this->batch = AdmissionBatch::create([
        'academic_period_id' => $this->period->id,
        'name' => 'Gelombang 1',
        'wave_number' => 1,
        'opens_at' => now()->subDay(),
        'closes_at' => now()->addDay(),
        'quota' => 100,
    ]);

    $this->shift = StudyShift::create([
        'name' => 'Sesi Sore',
        'starts_at' => '15:30:00',
        'ends_at' => '17:30:00',
    ]);

    $this->kelas = ClassGroup::create([
        'academic_period_id' => $this->period->id,
        'code' => 'SMP-7-A',
        'education_level' => 'SMP',
        'grade' => '7',
        'major' => null,
        'curriculum' => null,
        'capacity' => 30,
        'status' => 'aktif',
    ]);
});

function pendingApplication(array $overrides = []): Application
{
    return Application::create(array_merge([
        'registration_number' => 'REG-2026-0001',
        'batch_id' => app(AdmissionBatch::class)::first()?->id ?? AdmissionBatch::factory()?->create()?->id,
        'full_name' => 'Budi Santoso',
        'nickname' => 'Budi',
        'birth_date' => '2012-05-12',
        'school_name' => 'SDN Contoh 1',
        'school_grade' => '7',
        'education_level' => 'SMP',
        'phone_wa' => '081234567890',
        'address' => 'Jl. Pendidikan No. 1',
        'guardian_name' => 'Siti Aminah',
        'guardian_phone' => '081234567891',
        'group_wa' => '081234567892',
        'status' => 'menunggu_review',
        'submitted_at' => now(),
    ], $overrides));
}

/* ============================================================
   Admin update status
   ============================================================ */

test('admin can approve application status to diterima', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'diterima',
            'review_note' => 'Lolos verifikasi berkas.',
        ])
        ->assertRedirect(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->status)->toBe('diterima')
        ->and($app->reviewed_by)->toBe($this->admin->id)
        ->and($app->reviewed_at)->not->toBeNull()
        ->and($app->status_reason)->toBe('Lolos verifikasi berkas.');

    expect(ApplicationStatusHistory::where('application_id', $app->id)
        ->where('old_status', 'menunggu_review')
        ->where('new_status', 'diterima')
        ->where('changed_by', $this->admin->id)
        ->exists())->toBeTrue();
});

test('nama orang tua dari pendaftaran tampil di data siswa setelah diterima', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'diterima',
        ])
        ->assertSessionHas('success');

    $this->actingAs($this->admin)
        ->get(route('admin.dataSiswa'))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('Siti Aminah');
});

test('data siswa memakai nama wali dari pendaftaran saat relasi guardian kosong', function () {
    $student = Student::create([
        'full_name' => 'Rina Kusuma',
        'education_level' => 'SD',
        'status' => 'aktif',
    ]);

    Application::create([
        'registration_number' => 'REG-2026-0099',
        'full_name' => 'Rina Kusuma',
        'status' => 'diterima',
        'student_id' => $student->id,
        'guardian_name' => 'Ibu Ani Kusuma',
        'guardian_phone' => '081234567893',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.dataSiswa'))
        ->assertOk()
        ->assertSee('Rina Kusuma')
        ->assertSee('Ibu Ani Kusuma');
});

test('admin can reject application with review note', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'ditolak',
            'review_note' => 'Dokumen tidak lengkap.',
        ])
        ->assertRedirect(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->status)->toBe('ditolak')
        ->and($app->status_reason)->toBe('Dokumen tidak lengkap.');

    expect(ApplicationStatusHistory::where('application_id', $app->id)
        ->where('old_status', 'menunggu_review')
        ->where('new_status', 'ditolak')
        ->exists())->toBeTrue();
});

test('admin sees alasan penolakan on detail page after rejecting application', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'ditolak',
            'review_note' => 'Dokumen tidak lengkap.',
        ])
        ->assertRedirect(route('admin.pendaftaran.detail', $app->registration_number));

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertStatus(200)
        ->assertSee('Alasan Penolakan Pendaftaran')
        ->assertSee('Dokumen tidak lengkap.');
});

test('admin can request revision with review note', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'perlu_perbaikan',
            'review_note' => 'Upload ulang rapor semester genap.',
        ])
        ->assertRedirect(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->status)->toBe('perlu_perbaikan')
        ->and($app->status_reason)->toBe('Upload ulang rapor semester genap.');
});

test('review note is required when rejecting application', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'ditolak',
        ])
        ->assertSessionHasErrors('review_note');

    $app->refresh();
    expect($app->status)->toBe('menunggu_review');
});

test('review note is required when requesting revision', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'perlu_perbaikan',
        ])
        ->assertSessionHasErrors('review_note');

    $app->refresh();
    expect($app->status)->toBe('menunggu_review');
});

test('review note is optional when approving application', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'diterima',
        ])
        ->assertRedirect(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->status)->toBe('diterima');
});

test('invalid status is rejected', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'invalid_status',
        ])
        ->assertSessionHasErrors('status');

    $app->refresh();
    expect($app->status)->toBe('menunggu_review');
});

test('cannot change status from diterima to menunggu_review (invalid transition)', function () {
    $app = pendingApplication(['status' => 'diterima']);

    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'menunggu_review',
            'review_note' => 'Kembali ke menunggu.',
        ])
        ->assertSessionHasErrors('status');

    $app->refresh();
    expect($app->status)->toBe('diterima');
});

/* ============================================================
   Authorization
   ============================================================ */

test('non-admin roles cannot access status update', function () {
    $app = pendingApplication();

    foreach ([
        $this->manager,
        $this->tentor,
        $this->siswa,
        $this->ortu,
    ] as $user) {
        $this->actingAs($user)
            ->patch(route('admin.pendaftaran.status', $app->registration_number), [
                'status' => 'diterima',
                'review_note' => 'Test.',
            ])
            ->assertStatus(302)
            ->assertRedirect(route($user->role.'.dashboard'));
    }
});

test('guest cannot access status update and is redirected to login', function () {
    $app = pendingApplication();

    $this->patch(route('admin.pendaftaran.status', $app->registration_number), [
        'status' => 'diterima',
        'review_note' => 'Test.',
    ])->assertRedirect(route('login'));
});

test('admin can view pendaftaran detail page', function () {
    $app = pendingApplication();

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertStatus(200)
        ->assertSee($app->full_name)
        ->assertSee($app->registration_number);
});

/* ============================================================
   Payment page - only accessible for approved applications
   ============================================================ */

test('payment page is accessible for approved application', function () {
    $app = pendingApplication(['status' => 'diterima']);

    $this->get(route('pendaftaran.bayar', $app->registration_number))
        ->assertStatus(200)
        ->assertSee($app->registration_number);
});

test('payment page hides the main navbar', function () {
    $app = pendingApplication(['status' => 'diterima']);

    $this->get(route('pendaftaran.bayar', $app->registration_number))
        ->assertStatus(200)
        ->assertDontSee('Masuk / Login')
        ->assertDontSee('Daftar Sekarang')
        ->assertDontSee('Cek Status Pendaftaran');
});

test('other public pages still show the main navbar', function () {
    $this->get(route('home'))
        ->assertStatus(200)
        ->assertSee('Masuk / Login');
});

test('payment page rejects application that is not yet approved', function () {
    $app = pendingApplication(['status' => 'menunggu_review']);

    $this->get(route('pendaftaran.bayar', $app->registration_number))
        ->assertStatus(403);
});

test('payment page redirects to account creation when payment is already lunas', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'lunas',
    ]);

    $this->get(route('pendaftaran.bayar', $app->registration_number))
        ->assertRedirect(route('pendaftaran.buatAkun', $app->registration_number));
});

/* ============================================================
   Payment submission
   ============================================================ */

test('payment submission saves receipt file and sets menunggu_verifikasi', function () {
    $app = pendingApplication(['status' => 'diterima']);

    $this->post(route('pendaftaran.bayar.simpan', $app->registration_number), [
        'payment_method' => 'transfer_bank',
        'bukti_transfer' => UploadedFile::fake()->image('bukti.jpg'),
    ])->assertRedirect(route('pendaftaran.bayar', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->payment_status)->toBe('menunggu_verifikasi')
        ->and($app->payment_proof_path)->not->toBeNull();
});

test('payment submission without file still works for xendit method', function () {
    $app = pendingApplication(['status' => 'diterima']);

    $this->post(route('pendaftaran.bayar.simpan', $app->registration_number), [
        'payment_method' => 'xendit',
    ])->assertRedirect(route('pendaftaran.bayar', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->payment_status)->toBe('menunggu_verifikasi');
});

/* ============================================================
   Account creation after payment
   ============================================================ */

test('account creation page is accessible only after payment lunas', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'lunas',
    ]);

    $this->get(route('pendaftaran.buatAkun', $app->registration_number))
        ->assertStatus(200)
        ->assertSee($app->registration_number);
});

test('account creation page shows the waiting screen while payment is not yet lunas', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'menunggu_verifikasi',
    ]);

    $this->get(route('pendaftaran.buatAkun', $app->registration_number))
        ->assertStatus(200)
        ->assertSee('Menunggu Konfirmasi Pembayaran');
});

test('payment status endpoint reports the payment state', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'belum_bayar',
    ]);

    $this->getJson(route('pendaftaran.status', $app->registration_number))
        ->assertOk()
        ->assertJson([
            'payment_status' => 'belum_bayar',
            'lunas' => false,
            'accounts_created' => false,
        ]);
});

test('account creation creates siswa user with correct role', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'lunas',
    ]);

    // Buat data siswa induk agar ada student_id yang dapat ditetapkan rombelnya.
    $student = Student::create([
        'full_name' => 'Budi Santoso',
        'education_level' => 'SMP',
        'school_grade' => '7',
        'status' => 'aktif',
    ]);
    $app->update(['student_id' => $student->id]);

    $this->post(route('pendaftaran.buatAkun.simpan', $app->registration_number), [
        'siswa_name' => 'Budi Santoso',
        'siswa_email' => 'siswa@example.com',
        'siswa_password' => 'rahasia123',
        'siswa_password_confirmation' => 'rahasia123',
        'class_group_id' => $this->kelas->id,
    ])->assertRedirect(route('pendaftaran.berhasil', $app->registration_number))
        ->assertSessionHas('success');

    $siswa = User::where('email', 'siswa@example.com')->first();

    expect(User::where('email', 'ortu@example.com')->exists())->toBeFalse();

    expect($siswa)->not->toBeNull()
        ->and($siswa->role)->toBe('siswa')
        ->and($siswa->name)->toBe('Budi Santoso');

    $app->refresh();
    expect($app->accounts_created)->toBeTrue();

    $student->refresh();
    expect($student->enrollments()->where('status', 'aktif')->exists())->toBeTrue();
    expect($student->enrollments()->where('status', 'aktif')->value('class_group_id'))->toBe($this->kelas->id);
});

test('pembuatan akun tidak membuat akun orang tua', function () {
    $app = pendingApplication(['email' => 'wali@example.com']);

    // Persetujuan admin membuat data siswa + wali dari pendaftaran.
    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.status', $app->registration_number), [
            'status' => 'diterima',
        ])
        ->assertSessionHas('success');

    $app->refresh();
    $app->update(['payment_status' => 'lunas']);

    // Email pendaftar adalah email wali.
    expect(Guardian::where('name', 'Siti Aminah')->firstOrFail()->email)->toBe('wali@example.com');

    $this->post(route('pendaftaran.buatAkun.simpan', $app->registration_number), [
        'siswa_name' => 'Budi Santoso',
        'siswa_email' => 'siswa@example.com',
        'siswa_password' => 'rahasia123',
        'siswa_password_confirmation' => 'rahasia123',
        'class_group_id' => $this->kelas->id,
    ])->assertRedirect(route('pendaftaran.berhasil', $app->registration_number));

    $siswa = User::where('email', 'siswa@example.com')->firstOrFail();

    expect(User::where('email', 'ortu@example.com')->exists())->toBeFalse();

    $guardian = Guardian::where('name', 'Siti Aminah')->firstOrFail();
    expect($guardian->user_id)->toBeNull()
        ->and($guardian->email)->toBe('wali@example.com');

    $student = Student::findOrFail($app->student_id);
    expect($student->user_id)->toBe($siswa->id);
});

test('email must be unique for siswa', function () {
    User::factory()->create(['email' => 'siswa@example.com', 'role' => 'siswa']);

    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'lunas',
    ]);

    $this->post(route('pendaftaran.buatAkun.simpan', $app->registration_number), [
        'siswa_name' => 'Budi Santoso',
        'siswa_email' => 'siswa@example.com',
        'siswa_password' => 'rahasia123',
        'siswa_password_confirmation' => 'rahasia123',
    ])->assertSessionHasErrors('siswa_email');
});

test('password confirmation must match', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'lunas',
    ]);

    $this->post(route('pendaftaran.buatAkun.simpan', $app->registration_number), [
        'siswa_name' => 'Budi Santoso',
        'siswa_email' => 'siswa@example.com',
        'siswa_password' => 'rahasia123',
        'siswa_password_confirmation' => 'wrong',
    ])->assertSessionHasErrors('siswa_password_confirmation');
});

test('cannot create account twice (accounts_created already true)', function () {
    $app = pendingApplication([
        'status' => 'diterima',
        'payment_status' => 'lunas',
        'accounts_created' => true,
    ]);

    $this->get(route('pendaftaran.buatAkun', $app->registration_number))
        ->assertStatus(403);
});

/* ============================================================
   User correction (perbaikan) updates application data
   ============================================================ */

test('wali dapat memperbarui berkas dan data pribadi saat perbaikan', function () {
    $app = pendingApplication([
        'status' => 'perlu_perbaikan',
        'status_reason' => 'Nama dan alamat salah.',
        'full_name' => 'Budi Lama',
        'email' => 'budi.lama@example.com',
        'address' => 'Jl. Lama No. 1',
    ]);

    $this->post(route('pendaftaran.update-documents', $app->registration_number), [
        'nama_lengkap' => 'Budi Santoso Benar',
        'email' => 'budi.baru@example.com',
        'alamat' => 'Jl. Pendidikan Baru No. 5',
        'rapor_ganjil' => UploadedFile::fake()->image('rapor-ganjil.jpg'),
        'rapor_genap' => UploadedFile::fake()->image('rapor-genap.jpg'),
    ])->assertRedirect(route('cek-status.result', $app->registration_number))
        ->assertSessionHas('success');

    $app->refresh();
    expect($app->full_name)->toBe('Budi Santoso Benar')
        ->and($app->email)->toBe('budi.baru@example.com')
        ->and($app->address)->toBe('Jl. Pendidikan Baru No. 5')
        ->and($app->status)->toBe('menunggu_review')
        ->and($app->status_reason)->toBeNull();

    // Dokumen baru menjadi current.
    expect($app->documents()->where('is_current', true)->count())->toBe(2);
});

test('field yang tidak diisi tidak diupdate saat perbaikan', function () {
    $app = pendingApplication([
        'status' => 'perlu_perbaikan',
        'full_name' => 'Budi Lama',
        'email' => 'budi.lama@example.com',
    ]);

    $this->post(route('pendaftaran.update-documents', $app->registration_number), [
        'email' => 'budi.baru@example.com',
        'rapor_ganjil' => UploadedFile::fake()->image('rapor-ganjil.jpg'),
        'rapor_genap' => UploadedFile::fake()->image('rapor-genap.jpg'),
    ])->assertRedirect(route('cek-status.result', $app->registration_number));

    $app->refresh();
    expect($app->full_name)->toBe('Budi Lama')
        ->and($app->email)->toBe('budi.baru@example.com');
});

test('admin melihat data terbaru di halaman detail setelah perbaikan wali', function () {
    $app = pendingApplication([
        'status' => 'perlu_perbaikan',
        'full_name' => 'Nama Lama',
    ]);

    $this->post(route('pendaftaran.update-documents', $app->registration_number), [
        'nama_lengkap' => 'Nama Baru',
        'rapor_ganjil' => UploadedFile::fake()->image('rapor-ganjil.jpg'),
        'rapor_genap' => UploadedFile::fake()->image('rapor-genap.jpg'),
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'aktif']))
        ->get(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertStatus(200)
        ->assertSee('Nama Baru')
        ->assertDontSee('Nama Lama');
});

test('admin hanya melihat berkas terbaru setelah wali memperbaiki dokumen', function () {
    $app = pendingApplication(['status' => 'perlu_perbaikan']);

    foreach (['rapor-lama-ganjil.jpg', 'rapor-lama-genap.jpg'] as $nama) {
        $file = File::create([
            'original_name' => $nama,
            'path' => 'applications/documents/'.$nama,
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1024,
            'uploaded_by' => null,
        ]);

        ApplicationDocument::create([
            'application_id' => $app->id,
            'type' => 'rapor',
            'file_id' => $file->id,
            'status' => 'menunggu',
            'is_current' => true,
        ]);
    }

    $this->post(route('pendaftaran.update-documents', $app->registration_number), [
        'rapor_ganjil' => UploadedFile::fake()->image('rapor-baru-ganjil.jpg'),
        'rapor_genap' => UploadedFile::fake()->image('rapor-baru-genap.jpg'),
    ])->assertRedirect(route('cek-status.result', $app->registration_number));

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertStatus(200)
        ->assertSee('2 Dari 2 Diunggah')
        ->assertSee('rapor-baru-ganjil.jpg')
        ->assertSee('rapor-baru-genap.jpg')
        ->assertDontSee('rapor-lama-ganjil.jpg')
        ->assertDontSee('rapor-lama-genap.jpg');
});

test('file rapor lama tetap dipertahankan jika wali hanya mengunggah ulang salah satu rapor', function () {
    $app = pendingApplication(['status' => 'perlu_perbaikan']);

    foreach (['rapor-lama-ganjil.jpg', 'rapor-lama-genap.jpg'] as $nama) {
        $file = File::create([
            'original_name' => $nama,
            'path' => 'applications/documents/'.$nama,
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1024,
            'uploaded_by' => null,
        ]);

        ApplicationDocument::create([
            'application_id' => $app->id,
            'type' => 'rapor',
            'file_id' => $file->id,
            'status' => 'menunggu',
            'is_current' => true,
        ]);
    }

    $this->post(route('pendaftaran.update-documents', $app->registration_number), [
        'rapor_genap' => UploadedFile::fake()->image('rapor-baru-genap.jpg'),
    ])->assertRedirect(route('cek-status.result', $app->registration_number));

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.detail', $app->registration_number))
        ->assertStatus(200)
        ->assertSee('2 Dari 2 Diunggah')
        ->assertSee('rapor-lama-ganjil.jpg')
        ->assertSee('rapor-baru-genap.jpg')
        ->assertDontSee('rapor-lama-genap.jpg');
});
