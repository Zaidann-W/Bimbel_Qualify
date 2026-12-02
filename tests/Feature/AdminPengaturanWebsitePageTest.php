<?php

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
    $this->actingAs($this->admin);
});

test('pengaturan website returns a successful response', function () {
    $response = $this->get('/admin/pengaturan-website');

    $response->assertStatus(200);
    $response->assertSee('Pengaturan Website Publik');
    $response->assertSee('Kelola ulasan testimoni siswa & wali murid yang tampil pada halaman beranda website pengunjung.', false);
    $response->assertSee('Manajemen Testimoni Siswa &amp; Wali Murid', false);
    $response->assertSee('Simpan Semua Perubahan');
    $response->assertSee('Bagian 01');
});

test('pengaturan website is reachable from its named route', function () {
    $this->get(route('admin.pengaturanWebsite'))->assertStatus(200);
});

test('pengaturan website menu is linked from the admin sidebar', function () {
    $this->get(route('admin.pengaturanWebsite'))
        ->assertStatus(200)
        ->assertSee(route('admin.pengaturanWebsite'));
});

test('pengaturan website lists every testimonial with its controls', function () {
    $response = $this->get(route('admin.pengaturanWebsite'));

    $response->assertStatus(200);
    $response->assertSee('Nabila Amanda, S.Ked');
    $response->assertSee('Bambang Wicaksono');
    $response->assertSee('Rizky Fauzan');
    $response->assertSee('Tayang');
    $response->assertSee('Tambah Testimoni');
});

test('admin can update, add, and delete testimonials in one save', function () {
    $response = $this->post(route('admin.pengaturanWebsite.update'), [
        'testimoni' => [
            [
                'id' => 1,
                'nama' => 'Nabila Amanda, S.Ked',
                'meta' => 'Alumni 2023 • FK Unpad',
                'rating' => 5,
                'kutipan' => 'Kutipan testimoni diperbarui lewat halaman admin.',
                'kategori' => 'Siswa Sukses',
                'tayang' => '1',
            ],
            [
                'id' => '',
                'nama' => 'Dewi Anggraini',
                'meta' => 'Alumni 2025 • ITB',
                'rating' => 4,
                'kutipan' => 'Program konsultasi jurusannya sangat membantu.',
                'kategori' => 'Wali Murid',
                'tayang' => '0',
            ],
        ],
        'testimoni_hapus' => [2],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertSame('Kutipan testimoni diperbarui lewat halaman admin.', Testimonial::find(1)->kutipan);
    $this->assertNull(Testimonial::find(2));
    $this->assertDatabaseHas('testimonials', [
        'nama' => 'Dewi Anggraini',
        'inisial' => 'DA',
        'kategori' => 'Wali Murid',
        'avatar' => 'bg-espresso text-white',
        'tayang' => false,
    ]);
});

test('pengaturan website is not accessible to other roles', function () {
    $this->actingAs(User::factory()->create(['role' => 'siswa', 'status' => 'aktif']));

    $this->get(route('admin.pengaturanWebsite'))->assertRedirect(route('siswa.dashboard'));
});
