<?php

use App\Models\AcademicPeriod;
use App\Models\ClassGroup;
use App\Models\Enrollment;
use App\Models\File;
use App\Models\Material;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');

    $this->user = User::factory()->create(['role' => 'siswa', 'status' => 'aktif']);
    $this->actingAs($this->user);

    $periode = AcademicPeriod::create([
        'academic_year' => '2026/2027',
        'semester' => 'ganjil',
        'starts_on' => '2026-07-01',
        'ends_on' => '2026-12-31',
        'is_active' => true,
    ]);

    $this->kelas = ClassGroup::create([
        'academic_period_id' => $periode->id,
        'code' => '12-IPA-1',
        'education_level' => 'SMA',
        'grade' => '12',
        'major' => 'IPA',
        'status' => 'aktif',
    ]);

    $kelasLain = ClassGroup::create([
        'academic_period_id' => $periode->id,
        'code' => '12-IPA-2',
        'education_level' => 'SMA',
        'grade' => '12',
        'major' => 'IPA',
        'status' => 'aktif',
    ]);

    $this->kelasLain = $kelasLain;

    $siswa = Student::create([
        'user_id' => $this->user->id,
        'full_name' => 'Aisyah Putri Azzahra',
        'nickname' => 'Aisyah',
        'nisn' => '0098123471',
        'status' => 'aktif',
    ]);

    Enrollment::create([
        'student_id' => $siswa->id,
        'class_group_id' => $this->kelas->id,
        'started_on' => '2026-07-14',
        'status' => 'aktif',
    ]);

    $this->mapel = Subject::create(['code' => 'MTK', 'name' => 'Matematika Saintek']);

    Storage::disk('local')->put('materi/modul-08.pdf', 'isi modul matematika');

    $this->materi = Material::create([
        'title' => 'Modul 08: Trik Cepat Integral & Limit Aljabar',
        'description' => 'Metode Huruf dan rumus cepat limit.',
        'subject_id' => $this->mapel->id,
        'file_id' => File::create([
            'original_name' => 'modul-08.pdf',
            'path' => 'materi/modul-08.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => 4404019,
        ])->id,
        'status' => 'terbit',
        'allow_download' => true,
        'published_at' => now(),
    ]);

    $this->materi->classGroups()->attach($this->kelas->id);
});

test('siswa dapat membuka modul secara inline tanpa paksa unduhan', function () {
    $response = $this->get(route('siswa.materi.unduh', $this->materi));

    $response->assertStatus(200);
    $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
});

test('siswa dapat membuka modul meskipun ditandai hanya baca, tanpa paksa unduhan', function () {
    $this->materi->update(['allow_download' => false]);

    $response = $this->get(route('siswa.materi.unduh', $this->materi));

    $response->assertStatus(200);
    $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
});

test('siswa dari kelas lain tidak dapat membuka modul', function () {
    $this->materi->classGroups()->sync([$this->kelasLain->id]);

    $this->get(route('siswa.materi.unduh', $this->materi))->assertForbidden();
});

test('modul berstatus draf tidak dapat dibuka siswa', function () {
    $this->materi->update(['status' => 'draf']);

    $this->get(route('siswa.materi.unduh', $this->materi))->assertNotFound();
});

test('halaman materi siswa selalu menampilkan aksi buka, tanpa opsi unduhan', function () {
    $this->get(route('siswa.materi'))
        ->assertStatus(200)
        ->assertSee(route('siswa.materi.unduh', $this->materi))
        ->assertSee('Buka Materi')
        ->assertDontSee('Unduh Modul')
        ->assertDontSee('Hanya Baca');

    $this->materi->update(['allow_download' => false]);

    $this->get(route('siswa.materi'))
        ->assertStatus(200)
        ->assertSee('Buka Materi')
        ->assertDontSee('Unduh Modul')
        ->assertDontSee('Hanya Baca');
});

test('siswa tanpa kelas aktif tidak melihat modul kelas lain', function () {
    Enrollment::query()->delete();

    $this->get(route('siswa.materi'))
        ->assertStatus(200)
        ->assertDontSee('Modul 08: Trik Cepat Integral & Limit Aljabar')
        ->assertSee('Belum ada modul yang dirilis untuk kelasmu.');
});
