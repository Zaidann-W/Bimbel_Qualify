<?php

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
    $this->actingAs($this->admin);
});

function pendaftaranRow(array $overrides = []): Application
{
    return Application::create(array_merge([
        'registration_number' => 'REG-2026-0101',
        'full_name' => 'Aisyah Putri Azzahra',
        'nisn' => '0098123471',
        'school_name' => 'SMPN 1 Contoh',
        'school_grade' => '8',
        'education_level' => 'SMP',
        'status' => 'menunggu_review',
        'submitted_at' => now(),
    ], $overrides));
}

test('ekspor csv pendaftaran mengembalikan data pendaftar', function () {
    pendaftaranRow();

    $response = $this->get(route('admin.laporanPendaftaran.export', ['format' => 'csv']));

    $response->assertStatus(200);
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $csv = $response->streamedContent();
    expect($csv)
        ->toContain('Aisyah Putri Azzahra')
        ->toContain('0098123471')
        ->toContain('Menunggu Review')
        ->toContain('SMP 8');
});

test('ekspor csv pendaftaran menampilkan nama pihak yang mencatat status', function () {
    $application = pendaftaranRow(['status' => 'diterima']);

    ApplicationStatusHistory::create([
        'application_id' => $application->id,
        'old_status' => 'menunggu_review',
        'new_status' => 'diterima',
        'reason' => 'Berkas lengkap.',
        'changed_by' => $this->admin->id,
    ]);

    $response = $this->get(route('admin.laporanPendaftaran.export', ['format' => 'csv']));

    $response->assertStatus(200);
    expect($response->streamedContent())->toContain($this->admin->name);
});

test('ekspor csv pendaftaran memakai nis siswa bila pendaftar sudah diterima', function () {
    $student = Student::create([
        'nis' => 'QLF-2026-0007',
        'full_name' => 'Aisyah Putri Azzahra',
        'status' => 'aktif',
    ]);
    pendaftaranRow(['status' => 'diterima', 'student_id' => $student->id]);

    $response = $this->get(route('admin.laporanPendaftaran.export', ['format' => 'csv']));

    $response->assertStatus(200);
    expect($response->streamedContent())->toContain('QLF-2026-0007');
});

test('ekspor csv pendaftaran dapat difilter berdasarkan tanggal', function () {
    $lama = pendaftaranRow(['registration_number' => 'REG-2026-0101', 'full_name' => 'Pendaftar Lama']);
    $lama->forceFill(['created_at' => now()->subDays(5)])->save();

    pendaftaranRow(['registration_number' => 'REG-2026-0102', 'full_name' => 'Pendaftar Baru']);

    $response = $this->get(route('admin.laporanPendaftaran.export', [
        'format' => 'csv',
        'start_date' => now()->subDay()->toDateString(),
    ]));

    $response->assertStatus(200);

    $csv = $response->streamedContent();
    expect($csv)->toContain('Pendaftar Baru')->not->toContain('Pendaftar Lama');
});

test('ekspor pdf pendaftaran dapat diunduh', function () {
    pendaftaranRow();

    $response = $this->get(route('admin.laporanPendaftaran.export', ['format' => 'pdf']));

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

test('ekspor pdf pendaftaran tetap jalan saat tidak ada data', function () {
    $response = $this->get(route('admin.laporanPendaftaran.export', ['format' => 'pdf']));

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});
