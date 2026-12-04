<?php

use App\Models\QualifixTicket;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'aktif']));

    $this->staff = StaffProfile::create([
        'user_id' => User::factory()->create(['role' => 'tentor', 'status' => 'aktif'])->id,
        'employee_number' => 'T001',
        'full_name_with_title' => 'Kak Hendra',
        'job_title' => 'Master Tentor Matematika',
        'status' => 'aktif',
    ]);

    $siswa = Student::create([
        'full_name' => 'Aisyah Putri Azzahra',
        'nisn' => '0098123471',
        'status' => 'aktif',
    ]);

    $mapel = Subject::create(['code' => 'MTK', 'name' => 'Matematika Saintek']);

    $this->ticket = QualifixTicket::create([
        'ticket_number' => 'KPR-0101',
        'student_id' => $siswa->id,
        'subject_id' => $mapel->id,
        'class_group_id' => null,
        'title' => 'Barisan & Deret Geometri Tak Hingga',
        'question' => 'Kak Hendra, mohon bantuannya untuk soal nomor 6 deret geometri tak hingga.',
        'status' => 'menunggu_tentor',
        'submitted_at' => now(),
    ]);
    $this->ticket->staff()->attach($this->staff->id);
});

test('ekspor csv qualifix menampilkan tentor yang menangani tiket', function () {
    $response = $this->get(route('admin.laporanQualifix.export', ['format' => 'csv']));

    $response->assertStatus(200);

    $csv = $response->streamedContent();
    expect($csv)->toContain('Aisyah Putri Azzahra')->toContain('Kak Hendra');
});

test('ekspor csv qualifix tetap jalan tanpa tentor yang ditugaskan', function () {
    $this->ticket->staff()->detach();

    $response = $this->get(route('admin.laporanQualifix.export', ['format' => 'csv']));

    $response->assertStatus(200);

    $csv = $response->streamedContent();
    expect($csv)->toContain('Aisyah Putri Azzahra')->toContain('Menunggu');
});

test('ekspor pdf qualifix dapat diunduh', function () {
    $response = $this->get(route('admin.laporanQualifix.export', ['format' => 'pdf']));

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

test('ekspor csv qualifix dapat difilter berdasarkan status', function () {
    $response = $this->get(route('admin.laporanQualifix.export', [
        'format' => 'csv',
        'status' => 'Menunggu',
    ]));

    $response->assertStatus(200);
    expect($response->streamedContent())->toContain('Aisyah Putri Azzahra');

    $responseKosong = $this->get(route('admin.laporanQualifix.export', [
        'format' => 'csv',
        'status' => 'Selesai',
    ]));

    $responseKosong->assertStatus(200);
    expect($responseKosong->streamedContent())->not->toContain('Aisyah Putri Azzahra');
});
