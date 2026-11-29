<?php

use App\Models\File;
use App\Models\QualifixAnswer;
use App\Models\QualifixAttachment;
use App\Models\QualifixTicket;
use App\Models\StaffProfile;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');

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
        'ticket_number' => 'KPR-202611-0001',
        'student_id' => $this->siswa->id,
        'subject_id' => $this->mapel->id,
        'title' => 'Barisan Geometri Bertingkat',
        'question' => 'Kak, saya sudah pakai rumus suku ke-n tapi hasilnya 512.',
        'status' => 'sedang_dibahas',
        'submitted_at' => now(),
    ]);
    $this->ticket->staff()->attach($this->tentor->id);

    QualifixAnswer::create([
        'ticket_id' => $this->ticket->id,
        'staff_id' => $this->tentor->id,
        'body' => 'Langkah pertama, tentukan rasio bertingkatnya dulu dari suku pertama.',
        'status' => 'terkirim',
        'sent_at' => now(),
    ]);
});

test('siswa dapat melihat detail tiket beserta jawaban tentor', function () {
    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Barisan Geometri Bertingkat')
        ->assertSee('KPR-202611-0001')
        ->assertSee('Langkah pertama, tentukan rasio')
        ->assertSee('Kak Hendra')
        ->assertSee('Jawaban & Penjelasan Tentor')
        ->assertSee('Tandai Selesai & Paham');
});

test('jawaban multi-paragraf tampil sebagai langkah bernomor dan panel kesimpulan', function () {
    $tiketBaru = QualifixTicket::create([
        'ticket_number' => 'KPR-202611-0009',
        'student_id' => $this->siswa->id,
        'subject_id' => $this->mapel->id,
        'title' => 'Barisan Geometri',
        'question' => 'Berapa suku ke-10 dari barisan ini?',
        'status' => 'sedang_dibahas',
        'submitted_at' => now(),
    ]);

    QualifixAnswer::create([
        'ticket_id' => $tiketBaru->id,
        'staff_id' => $this->tentor->id,
        'body' => "Tentukan nilai awal dan rasio dari barisan.\n\nSubstitusikan ke rumus suku ke-10.\n\nJadi jawaban akhirnya adalah 1.024.",
        'status' => 'terkirim',
        'sent_at' => now(),
    ]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $tiketBaru->id))
        ->assertStatus(200)
        ->assertSee('Tentukan nilai awal dan rasio dari barisan.')
        ->assertSee('Substitusikan ke rumus suku ke-10.')
        ->assertSee('Kesimpulan')
        ->assertSee('Jadi jawaban akhirnya adalah 1.024.');
});

test('jawaban satu paragraf tampil tanpa panel kesimpulan', function () {
    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Langkah pertama, tentukan rasio')
        ->assertDontSee('Kesimpulan');
});

test('halaman detail dapat diakses dari rute bernama', function () {
    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200);
});

test('daftar qualifix tertaut ke halaman detail', function () {
    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix'))
        ->assertStatus(200)
        ->assertSee(route('siswa.qualifix.show', $this->ticket->id), false);
});

test('tamu dialihkan ke halaman login', function () {
    $this->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertRedirect(route('login'));
});

test('siswa tidak dapat membuka tiket milik siswa lain', function () {
    $this->actingAs($this->siswaLainUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(403);
});

test('siswa tanpa data siswa tidak dapat membuka detail', function () {
    $tanpaSiswa = User::factory()->create(['role' => 'siswa', 'status' => 'aktif']);

    $this->actingAs($tanpaSiswa)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(403);
});

test('halaman menampilkan keadaan kosong saat belum ada jawaban', function () {
    $tiketMenunggu = QualifixTicket::create([
        'ticket_number' => 'KPR-202611-0002',
        'student_id' => $this->siswa->id,
        'subject_id' => $this->mapel->id,
        'title' => 'Integral Parsial',
        'question' => 'Bagaimana cara memilih u dan dv?',
        'status' => 'menunggu_tentor',
        'submitted_at' => now(),
    ]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $tiketMenunggu->id))
        ->assertStatus(200)
        ->assertSee('Belum ada jawaban')
        ->assertSee('Menunggu Jawaban')
        ->assertDontSee('Tandai Selesai & Paham');
});

test('lampiran soal tampil sebagai galeri pada halaman detail', function () {
    Storage::disk('local')->put('qualifix/foto-soal.jpg', 'isi-gambar');
    Storage::disk('local')->put('qualifix/soal-lengkap.pdf', 'isi-pdf');
    $foto = File::create([
        'original_name' => 'foto-soal.jpg',
        'path' => 'qualifix/foto-soal.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 2048,
        'uploaded_by' => $this->siswaUser->id,
    ]);
    $pdf = File::create([
        'original_name' => 'soal-lengkap.pdf',
        'path' => 'qualifix/soal-lengkap.pdf',
        'mime_type' => 'application/pdf',
        'size_bytes' => 4096,
        'uploaded_by' => $this->siswaUser->id,
    ]);
    QualifixAttachment::create(['ticket_id' => $this->ticket->id, 'answer_id' => null, 'file_id' => $foto->id]);
    QualifixAttachment::create(['ticket_id' => $this->ticket->id, 'answer_id' => null, 'file_id' => $pdf->id]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('data-lampiran-thumb', false)
        ->assertSee('soal-lengkap.pdf')
        ->assertSee('Foto soal: foto-soal.jpg');
});

test('berkas non-gambar tampil sebagai panel berkas utama', function () {
    Storage::disk('local')->put('qualifix/soal-lengkap.pdf', 'isi-pdf');
    $pdf = File::create([
        'original_name' => 'soal-lengkap.pdf',
        'path' => 'qualifix/soal-lengkap.pdf',
        'mime_type' => 'application/pdf',
        'size_bytes' => 4096,
        'uploaded_by' => $this->siswaUser->id,
    ]);
    QualifixAttachment::create(['ticket_id' => $this->ticket->id, 'answer_id' => null, 'file_id' => $pdf->id]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Buka berkas')
        ->assertSee('PDF · 4.0 KB');
});

test('coretan pembahasan dari tentor tampil pada kartu jawaban', function () {
    Storage::disk('local')->put('qualifix/coretan-tentor.jpg', 'isi-coretan');
    $coretan = File::create([
        'original_name' => 'coretan-tentor.jpg',
        'path' => 'qualifix/coretan-tentor.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1536,
        'uploaded_by' => $this->tentorUser->id,
    ]);
    $jawaban = QualifixAnswer::where('ticket_id', $this->ticket->id)->first();
    QualifixAttachment::create(['ticket_id' => $this->ticket->id, 'answer_id' => $jawaban->id, 'file_id' => $coretan->id]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Coretan pembahasan')
        ->assertSee('coretan-tentor.jpg');
});

test('siswa pemilik dapat membuka lampiran pertanyaan', function () {
    Storage::disk('local')->put('qualifix/soal-uji.jpg', 'isi-berkas');
    $file = File::create([
        'original_name' => 'soal-uji.jpg',
        'path' => 'qualifix/soal-uji.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1024,
        'uploaded_by' => $this->siswaUser->id,
    ]);
    QualifixAttachment::create([
        'ticket_id' => $this->ticket->id,
        'answer_id' => null,
        'file_id' => $file->id,
    ]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.file', $file->id))
        ->assertStatus(200);
});

test('siswa lain tidak dapat membuka lampiran tiket orang lain', function () {
    Storage::disk('local')->put('qualifix/soal-uji.jpg', 'isi-berkas');
    $file = File::create([
        'original_name' => 'soal-uji.jpg',
        'path' => 'qualifix/soal-uji.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1024,
        'uploaded_by' => $this->siswaUser->id,
    ]);
    QualifixAttachment::create([
        'ticket_id' => $this->ticket->id,
        'answer_id' => null,
        'file_id' => $file->id,
    ]);

    $this->actingAs($this->siswaLainUser)
        ->get(route('siswa.qualifix.file', $file->id))
        ->assertStatus(403);
});

test('berkas yang tidak terlampir pada tiket manapun tidak dapat dibuka', function () {
    Storage::disk('local')->put('qualifix/bebas.jpg', 'isi-berkas');
    $file = File::create([
        'original_name' => 'bebas.jpg',
        'path' => 'qualifix/bebas.jpg',
        'mime_type' => 'image/jpeg',
        'size_bytes' => 1024,
        'uploaded_by' => $this->siswaUser->id,
    ]);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.file', $file->id))
        ->assertStatus(403);
});

test('siswa dapat menandai tiket sudah dipahami', function () {
    $this->actingAs($this->siswaUser)
        ->post(route('siswa.qualifix.paham', $this->ticket->id))
        ->assertStatus(302)
        ->assertSessionHas('sukses');

    $this->assertDatabaseHas('qualifix_tickets', [
        'id' => $this->ticket->id,
        'status' => 'selesai',
    ]);
    $this->assertNotNull($this->ticket->fresh()->resolved_at);

    $this->actingAs($this->siswaUser)
        ->get(route('siswa.qualifix.show', $this->ticket->id))
        ->assertStatus(200)
        ->assertSee('Pembahasan sudah selesai')
        ->assertDontSee('Tandai Selesai & Paham');
});

test('tiket yang belum dijawab tidak dapat ditandai paham', function () {
    $tiketMenunggu = QualifixTicket::create([
        'ticket_number' => 'KPR-202611-0003',
        'student_id' => $this->siswa->id,
        'subject_id' => $this->mapel->id,
        'title' => 'Turunan Fungsi Komposit',
        'question' => 'Kenapa rantainya dikalikan turunan dalam?',
        'status' => 'menunggu_tentor',
        'submitted_at' => now(),
    ]);

    $this->actingAs($this->siswaUser)
        ->post(route('siswa.qualifix.paham', $tiketMenunggu->id))
        ->assertStatus(403);
});

test('siswa tidak dapat menandai paham pada tiket milik siswa lain', function () {
    $this->actingAs($this->siswaLainUser)
        ->post(route('siswa.qualifix.paham', $this->ticket->id))
        ->assertStatus(403);

    $this->assertDatabaseHas('qualifix_tickets', [
        'id' => $this->ticket->id,
        'status' => 'sedang_dibahas',
    ]);
});
