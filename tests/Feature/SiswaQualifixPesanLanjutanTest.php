<?php

use App\Models\QualifixTicket;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->siswaUser = User::factory()->create(['role' => 'siswa', 'status' => 'aktif']);
    $this->siswa = Student::create([
        'user_id' => $this->siswaUser->id,
        'full_name' => 'Aisyah Putri Azzahra',
        'nickname' => 'Aisyah',
        'nisn' => '0098123471',
        'status' => 'aktif',
    ]);

    $this->siswaLainUser = User::factory()->create(['role' => 'siswa', 'status' => 'aktif']);
    $this->siswaLain = Student::create([
        'user_id' => $this->siswaLainUser->id,
        'full_name' => 'Bima Santoso',
        'status' => 'aktif',
    ]);

    $this->mapel = Subject::create(['code' => 'MTK', 'name' => 'Matematika Saintek']);

    $this->tentorUser = User::factory()->create(['role' => 'tentor', 'status' => 'aktif']);
    $this->tentor = StaffProfile::create([
        'user_id' => $this->tentorUser->id,
        'employee_number' => 'T001',
        'full_name_with_title' => 'Kak Hendra',
        'job_title' => 'Master Tentor Matematika',
        'status' => 'aktif',
    ]);

    $this->ticket = QualifixTicket::create([
        'ticket_number' => 'KPR-202611-0010',
        'student_id' => $this->siswa->id,
        'subject_id' => $this->mapel->id,
        'title' => 'Barisan Geometri Bertingkat',
        'question' => 'Kak, saya bingung menentukan rasio bertingkatnya.',
        'status' => 'sedang_dibahas',
        'submitted_at' => now(),
    ]);
    $this->ticket->staff()->attach($this->tentor->id);
});

function tiketQualifixDenganStatus(string $status): QualifixTicket
{
    return QualifixTicket::create([
        'ticket_number' => 'KPR-202611-'.fake()->unique()->numberBetween(1000, 9999),
        'student_id' => test()->siswa->id,
        'subject_id' => test()->mapel->id,
        'title' => 'Soal '.$status,
        'question' => 'Pertanyaan untuk status '.$status,
        'status' => $status,
        'submitted_at' => now(),
    ]);
}

test('siswa dapat mengirim pesan lanjutan pada tiket yang sedang dibahas', function () {
    $this->actingAs($this->siswaUser)
        ->post(route('siswa.qualifix.pesan', $this->ticket->id), [
            'body' => 'Kak, langkah ke-2 masih membingungkan. Bisa dijelaskan ulang?',
        ])
        ->assertRedirect(route('siswa.qualifix.show', $this->ticket->id))
        ->assertSessionHas('sukses');

    $this->assertDatabaseHas('qualifix_messages', [
        'ticket_id' => $this->ticket->id,
        'user_id' => $this->siswaUser->id,
        'body' => 'Kak, langkah ke-2 masih membingungkan. Bisa dijelaskan ulang?',
    ]);
});

test('pesan lanjutan tampil pada halaman detail tiket', function () {
    $this->actingAs($this->siswaUser)
        ->post(route('siswa.qualifix.pesan', $this->ticket->id), [
            'body' => 'Kenapa pangkatnya sembilan, bukan sepuluh?',
        ]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Kenapa pangkatnya sembilan, bukan sepuluh?');
});

test('pesan lanjutan wajib diisi', function () {
    $this->actingAs($this->siswaUser)
        ->from(route('siswa.qualifix.show', $this->ticket->id))
        ->post(route('siswa.qualifix.pesan', $this->ticket->id), ['body' => ''])
        ->assertRedirect(route('siswa.qualifix.show', $this->ticket->id))
        ->assertSessionHasErrors('body');

    $this->assertDatabaseCount('qualifix_messages', 0);
});

test('siswa lain tidak dapat mengirim pesan lanjutan', function () {
    $this->actingAs($this->siswaLainUser)
        ->post(route('siswa.qualifix.pesan', $this->ticket->id), [
            'body' => 'Menyusup ke tiket orang lain',
        ])
        ->assertStatus(403);

    $this->assertDatabaseCount('qualifix_messages', 0);
});

test('tamu dialihkan ke halaman login', function () {
    $this->post(route('siswa.qualifix.pesan', $this->ticket->id), ['body' => 'Halo'])
        ->assertRedirect(route('login'));
});

test('tiket yang belum dijawab tidak dapat dikirimi pesan lanjutan', function () {
    $tiketMenunggu = tiketQualifixDenganStatus('menunggu_tentor');

    $this->actingAs($this->siswaUser)
        ->post(route('siswa.qualifix.pesan', $tiketMenunggu->id), ['body' => 'Tambah konteks soal'])
        ->assertStatus(403);

    $this->assertDatabaseCount('qualifix_messages', 0);
});

test('tiket yang sudah selesai tidak dapat dikirimi pesan lanjutan', function () {
    $tiketSelesai = tiketQualifixDenganStatus('selesai');

    $this->actingAs($this->siswaUser)
        ->post(route('siswa.qualifix.pesan', $tiketSelesai->id), ['body' => 'Minta penjelasan lagi'])
        ->assertStatus(403);

    $this->assertDatabaseCount('qualifix_messages', 0);
});

test('kolom pesan tampil selama pembahasan berjalan', function () {
    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Tulis pesan atau pertanyaan lanjutan');
});

test('kolom pesan disembunyikan setelah pembahasan ditutup', function () {
    $tiketSelesai = tiketQualifixDenganStatus('selesai');

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $tiketSelesai->id))
        ->assertStatus(200)
        ->assertDontSee('Tulis pesan atau pertanyaan lanjutan');
});
