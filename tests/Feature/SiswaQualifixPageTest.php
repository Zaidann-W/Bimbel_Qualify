<?php

use App\Models\AcademicPeriod;
use App\Models\ClassGroup;
use App\Models\Enrollment;
use App\Models\QualifixTicket;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'siswa', 'status' => 'aktif']);
    $this->actingAs($this->user);

    $periode = AcademicPeriod::create([
        'academic_year' => '2026/2027',
        'semester' => 'ganjil',
        'starts_on' => '2026-07-01',
        'ends_on' => '2026-12-31',
        'is_active' => true,
    ]);

    $kelas = ClassGroup::create([
        'academic_period_id' => $periode->id,
        'code' => '12-IPA-1',
        'education_level' => 'SMA',
        'grade' => '12',
        'major' => 'IPA',
        'status' => 'aktif',
    ]);

    $siswa = Student::create([
        'user_id' => $this->user->id,
        'full_name' => 'Aisyah Putri Azzahra',
        'nickname' => 'Aisyah',
        'nisn' => '0098123471',
        'status' => 'aktif',
    ]);

    Enrollment::create([
        'student_id' => $siswa->id,
        'class_group_id' => $kelas->id,
        'started_on' => '2026-07-14',
        'status' => 'aktif',
    ]);

    $mapel = Subject::create(['code' => 'MTK', 'name' => 'Matematika Saintek']);

    QualifixTicket::create([
        'ticket_number' => 'KPR-0001',
        'student_id' => $siswa->id,
        'subject_id' => $mapel->id,
        'class_group_id' => $kelas->id,
        'title' => 'Cara cepat limit 0/0',
        'question' => 'Kapan pakai L\'Hopital?',
        'status' => 'menunggu_tentor',
    ]);

    QualifixTicket::create([
        'ticket_number' => 'KPR-0002',
        'student_id' => $siswa->id,
        'subject_id' => $mapel->id,
        'class_group_id' => $kelas->id,
        'title' => 'Integral parsial',
        'question' => 'Bagaimana pilih u dan dv?',
        'status' => 'selesai',
    ]);
});

test('qualifix siswa page returns a successful response', function () {
    $this->get('/siswa/qualifix')
        ->assertStatus(200)
        ->assertSee('Total Diajukan')
        ->assertSee('Menunggu Jawaban')
        ->assertSee('Cara cepat limit 0/0')
        ->assertSee('Panduan Tanya Soal')
        ->assertSee('Ajukan Pertanyaan PR Baru');
});

test('qualifix siswa is reachable from its named route', function () {
    $this->get(route('siswa.qualifix'))->assertStatus(200);
});

test('tab menunggu menampilkan tiket berstatus menunggu_tentor saja', function () {
    $response = $this->get('/siswa/qualifix?status=menunggu');

    $response->assertStatus(200);
    $response->assertSee('Menunggu(1)', false);
    $response->assertSee('Cara cepat limit 0/0');
    $response->assertDontSee('Integral parsial');
    $response->assertDontSee('Belum ada pertanyaan yang diajukan.');
});

test('kartu statistik menunggu jawaban tidak menghitung tiket yang sedang dibahas', function () {
    $siswa = Student::firstWhere('user_id', $this->user->id);

    QualifixTicket::create([
        'ticket_number' => 'KPR-0003',
        'student_id' => $siswa->id,
        'subject_id' => Subject::first()->id,
        'title' => 'Sedang dibahas tentor',
        'question' => 'Sudah dijawab tapi belum selesai.',
        'status' => 'sedang_dibahas',
    ]);

    $response = $this->get('/siswa/qualifix');

    $response->assertStatus(200);
    $response->assertSee('Menunggu(1)', false);
    $response->assertSee('Dijawab(1)', false);
    $response->assertSee('Selesai(1)', false);
    $response->assertSee('Semua(3)', false);
});

test('qualifix menampilkan empty state tanpa pertanyaan', function () {
    QualifixTicket::query()->delete();
    $this->get('/siswa/qualifix')
        ->assertStatus(200)
        ->assertSee('Belum ada pertanyaan yang diajukan.');
});

test('form ajukan qualifix memiliki nilai default subject_id dan menandai field wajib', function () {
    $subject = Subject::first();

    $this->get('/siswa/qualifix')
        ->assertStatus(200)
        ->assertSee('id="ajukan-subject-id" value="'.$subject->id.'"', false)
        ->assertSee('Judul / Topik Soal <span class="text-ember-500">*</span>', false);
});

test('pengajuan qualifix gagal jika judul atau isi kosong dan menampilkan error saat redirect', function () {
    $subject = Subject::first();

    $this->from('/siswa/qualifix')
        ->followingRedirects()
        ->post(route('siswa.qualifix.store'), [
            'subject_id' => $subject->id,
            'title' => '',
            'question' => 'Pertanyaan yang tersimpan saat validasi gagal',
        ])
        ->assertStatus(200)
        ->assertSee('Judul soal harus diisi.')
        ->assertSee('Pertanyaan yang tersimpan saat validasi gagal')
        ->assertDontSee('id="qualifix-ajukan-modal" class="fixed inset-0 z-50 hidden', false);
});

test('pengajuan qualifix menolak lebih dari 2 berkas atau ukuran melebihi 2 MB', function () {
    Storage::fake('local');
    $subject = Subject::first();

    $this->from('/siswa/qualifix')
        ->post(route('siswa.qualifix.store'), [
            'subject_id' => $subject->id,
            'title' => 'Soal Fisika',
            'question' => 'Bagaimana menghitung percepatan?',
            'files' => [
                UploadedFile::fake()->create('file1.pdf', 500, 'application/pdf'),
                UploadedFile::fake()->create('file2.pdf', 500, 'application/pdf'),
                UploadedFile::fake()->create('file3.pdf', 500, 'application/pdf'),
            ],
        ])
        ->assertSessionHasErrors('files');

    $this->from('/siswa/qualifix')
        ->post(route('siswa.qualifix.store'), [
            'subject_id' => $subject->id,
            'title' => 'Soal Fisika',
            'question' => 'Bagaimana menghitung percepatan?',
            'files' => [
                UploadedFile::fake()->create('terlalu-besar.pdf', 2500, 'application/pdf'),
            ],
        ])
        ->assertSessionHasErrors('files.0');
});

test('pengajuan qualifix menerima maksimal 2 berkas valid hingga 2 MB', function () {
    Storage::fake('local');
    $subject = Subject::first();

    $this->post(route('siswa.qualifix.store'), [
        'subject_id' => $subject->id,
        'title' => 'Soal Turunan',
        'question' => 'Bagaimana turunan sin(2x)?',
        'files' => [
            UploadedFile::fake()->image('soal1.jpg')->size(1024),
            UploadedFile::fake()->create('soal2.pdf', 1500, 'application/pdf'),
        ],
    ])->assertRedirect(route('siswa.qualifix'));

    $ticket = QualifixTicket::where('title', 'Soal Turunan')->first();
    expect($ticket)->not->toBeNull();
    expect($ticket->attachments()->count())->toBe(2);
});
