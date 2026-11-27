<?php

use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
    $this->actingAs($this->admin);
});

/**
 * Data identitas wajib yang dikirim setiap kali halaman disimpan.
 */
function identitasPengaturanWebsite(): array
{
    return [
        'nama_lembaga' => 'BIMBEL QUALIFY',
        'slogan' => 'Bimbingan Belajar Menuju Kampus Impian & PTN Favorit',
        'whatsapp' => '+62 812-4455-8891',
        'email' => 'info@bimbelqualify.com',
        'alamat' => 'Jl. Dayang Sumbi No. 14, Coblong, Kota Bandung',
    ];
}

test('pengaturan website returns a successful response', function () {
    $response = $this->get('/admin/pengaturan-website');

    $response->assertStatus(200);
    $response->assertSee('Pengaturan Website Publik');
    $response->assertSee('Kelola identitas bimbel, kontak resmi cabang, informasi kelulusan siswa, dan testimoni yang tampil pada landing page pengunjung.', false);
    $response->assertSee('Identitas &amp; Kontak Resmi Bimbel', false);
    $response->assertSee('Foto &amp; Media Landing Page', false);
    $response->assertSee('Manajemen Testimoni Siswa &amp; Wali Murid', false);
    $response->assertSee('Simpan Semua Perubahan');
    $response->assertSee('Bagian 01');
    $response->assertSee('Bagian 02');
    $response->assertSee('Bagian 03');
});

test('pengaturan website is reachable from its named route', function () {
    $this->get(route('admin.pengaturanWebsite'))->assertStatus(200);
});

test('pengaturan website menu is linked from the admin sidebar', function () {
    $this->get(route('admin.pengaturanWebsite'))
        ->assertStatus(200)
        ->assertSee(route('admin.pengaturanWebsite'));
});

test('pengaturan website shows identity values from the database', function () {
    $response = $this->get(route('admin.pengaturanWebsite'));

    $response->assertStatus(200);
    $response->assertSee('BIMBEL QUALIFY');
    $response->assertSee('Bimbingan Belajar Menuju Kampus Impian &amp; PTN Favorit', false);
    $response->assertSee('info@bimbelqualify.com');
    $response->assertSee('Jl. Dayang Sumbi No. 14, Coblong, Kota Bandung');
    $response->assertSee('Terverifikasi');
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

test('pengaturan website shows the three landing photo slots', function () {
    $response = $this->get(route('admin.pengaturanWebsite'));

    $response->assertStatus(200);
    $response->assertSee('Foto Hero / Banner Utama');
    $response->assertSee('Foto Suasana &amp; Mentorship', false);
    $response->assertSee('Banner CTA Bawah');
    $response->assertSee('Hero Utama');
    $response->assertSee('Tentang Lembaga');
    $response->assertSee('Banner Pendaftaran');
    $response->assertSee('Ganti Foto');
});

test('admin can save identity changes', function () {
    $response = $this->post(route('admin.pengaturanWebsite.update'), array_merge(identitasPengaturanWebsite(), [
        'nama_lembaga' => 'BIMBEL QUALIFY BANDUNG',
        'slogan' => 'Belajar Lebih Terarah Bersama Qualify',
        'whatsapp' => '+62 812-9999-0000',
        'email' => 'halo@bimbelqualify.com',
        'alamat' => 'Jl. Contoh No. 7, Coblong, Kota Bandung',
    ]));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertSame('BIMBEL QUALIFY BANDUNG', WebsiteSetting::where('key', 'nama_lembaga')->value('value'));
    $this->assertSame('Belajar Lebih Terarah Bersama Qualify', WebsiteSetting::where('key', 'slogan')->value('value'));
    $this->assertSame('+62 812-9999-0000', WebsiteSetting::where('key', 'whatsapp')->value('value'));
    $this->assertSame('halo@bimbelqualify.com', WebsiteSetting::where('key', 'email')->value('value'));
    $this->assertSame('Jl. Contoh No. 7, Coblong, Kota Bandung', WebsiteSetting::where('key', 'alamat')->value('value'));
});

test('admin can replace a landing page photo', function () {
    Storage::fake('public');

    $response = $this->post(route('admin.pengaturanWebsite.update'), array_merge(identitasPengaturanWebsite(), [
        'foto_hero' => UploadedFile::fake()->image('hero-baru.jpg', 800, 500),
    ]));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $path = WebsiteSetting::where('key', 'foto_hero')->value('value');

    expect($path)->toContain('pengaturan-website/');
    Storage::disk('public')->assertExists($path);
});

test('admin can update, add, and delete testimonials in one save', function () {
    $response = $this->post(route('admin.pengaturanWebsite.update'), array_merge(identitasPengaturanWebsite(), [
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
    ]));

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

test('pengaturan website rejects an invalid email', function () {
    $response = $this->post(route('admin.pengaturanWebsite.update'), array_merge(identitasPengaturanWebsite(), [
        'email' => 'bukan-email',
    ]));

    $response->assertSessionHasErrors('email');
    $this->assertSame('info@bimbelqualify.com', WebsiteSetting::where('key', 'email')->value('value'));
});

test('pengaturan website is not accessible to other roles', function () {
    $this->actingAs(User::factory()->create(['role' => 'siswa', 'status' => 'aktif']));

    $this->get(route('admin.pengaturanWebsite'))->assertRedirect(route('siswa.dashboard'));
});
