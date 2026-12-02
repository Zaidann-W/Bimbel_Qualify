<?php

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function payloadTestimoni(): array
{
    return [
        'anti_spam_honeypot' => '',
        'rating' => 5,
        'peran' => 'Siswa SMA',
        'nama' => 'Nadira Putri',
        'pencapaian' => 'Lolos Kedokteran UGM / SMAN 3',
        'program' => 'Sekolah Menengah Atas (SMA) & UTBK',
        'kutipan' => 'Tentor QUALIFY membantu saya memahami konsep biologi dari dasar sampai bisa mengerjakan soal UTBK dengan tenang.',
    ];
}

test('halaman beranda menampilkan formulir testimoni', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Tulis Testimoni Tentang Bimbel QUALIFY')
        ->assertSee('Informasi Kelulusan & Rekam Prestasi')
        ->assertSee(route('testimoni.simpan'), false);
});

test('mengirim testimoni yang valid menyimpannya sebagai draf', function () {
    $sebelum = Testimonial::count();

    $response = $this->post(route('testimoni.simpan'), payloadTestimoni());

    $response->assertRedirect(route('home').'#tulis-testimoni');
    $response->assertSessionHas('testimoni_terkirim');
    $this->assertSame($sebelum + 1, Testimonial::count());

    $tersimpan = Testimonial::where('nama', 'Nadira Putri')->firstOrFail();

    $this->assertSame(5, $tersimpan->rating);
    $this->assertSame('NP', $tersimpan->inisial);
    $this->assertSame('Siswa SMA', $tersimpan->peran);
    $this->assertSame('Sekolah Menengah Atas (SMA) & UTBK', $tersimpan->program);
    $this->assertSame('Lolos Kedokteran UGM / SMAN 3', $tersimpan->meta);
    $this->assertSame('Siswa Sukses', $tersimpan->kategori);
    $this->assertSame(0, (int) $tersimpan->tayang);
    $this->assertSame(0, (int) $tersimpan->ekstra);
});

test('peran orang tua dikategorikan sebagai wali murid', function () {
    $payload = payloadTestimoni();
    $payload['peran'] = 'Orang Tua / Wali';

    $this->post(route('testimoni.simpan'), $payload)->assertRedirect();

    $this->assertSame('Wali Murid', Testimonial::where('nama', 'Nadira Putri')->firstOrFail()->kategori);
});

test('formulir yang belum lengkap ditolak dan pesannya khusus untuk formulir testimoni', function () {
    $sebelum = Testimonial::count();

    $response = $this->from(route('home'))->post(route('testimoni.simpan'), [
        'anti_spam_honeypot' => '',
        'rating' => '',
        'peran' => '',
        'nama' => '',
        'pencapaian' => '',
        'program' => '',
        'kutipan' => 'pendek',
    ]);

    $response->assertRedirect(route('home').'#tulis-testimoni');
    $response->assertSessionHasErrorsIn('testimoni', [
        'rating',
        'peran',
        'nama',
        'pencapaian',
        'program',
        'kutipan',
    ]);
    $response->assertSessionDoesntHaveErrors(
        ['rating', 'peran', 'nama', 'pencapaian', 'program', 'kutipan'],
        null,
        'default'
    );
    $this->assertSame($sebelum, Testimonial::count());
});

test('peran dan program di luar daftar resmi ditolak', function () {
    $payload = payloadTestimoni();
    $payload['peran'] = 'Siswa SMA Tingkat Kabupaten';
    $payload['program'] = 'Program Rahasia';

    $response = $this->post(route('testimoni.simpan'), $payload);

    $response->assertSessionHasErrorsIn('testimoni', ['peran', 'program']);
    $this->assertDatabaseMissing('testimonials', ['nama' => 'Nadira Putri']);
});

test('honeypot yang terisi bot ditolak', function () {
    $payload = payloadTestimoni();
    $payload['anti_spam_honeypot'] = 'http://spam.example';

    $response = $this->post(route('testimoni.simpan'), $payload);

    $response->assertSessionHasErrorsIn('testimoni', ['anti_spam_honeypot']);
    $this->assertDatabaseMissing('testimonials', ['nama' => 'Nadira Putri']);
});
