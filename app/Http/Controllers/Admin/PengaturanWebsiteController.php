<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanWebsiteController extends Controller
{
    /**
     * Tampilkan halaman pengaturan website publik (identitas, foto, testimoni).
     */
    public function index(): View
    {
        $settings = WebsiteSetting::all()->keyBy('key');
        $nilai = fn (string $key, string $default = ''): string => $settings->get($key)?->value ?? $default;

        return view('admin.pengaturan-website', [
            'identitas' => [
                [
                    'id' => 'nama_lembaga',
                    'label' => 'Nama Lembaga',
                    'ikon' => null,
                    'nilai' => $nilai('nama_lembaga', 'BIMBEL QUALIFY'),
                    'tipe' => 'text',
                    'terkunci' => true,
                    'verifikasi' => true,
                    'penuh' => false,
                ],
                [
                    'id' => 'slogan',
                    'label' => 'Slogan / Tagline Publik',
                    'ikon' => null,
                    'nilai' => $nilai('slogan'),
                    'tipe' => 'text',
                    'terkunci' => false,
                    'verifikasi' => false,
                    'penuh' => false,
                ],
                [
                    'id' => 'whatsapp',
                    'label' => 'Nomor WhatsApp CS',
                    'ikon' => 'whatsapp',
                    'nilai' => $nilai('whatsapp'),
                    'tipe' => 'tel',
                    'terkunci' => false,
                    'verifikasi' => false,
                    'penuh' => false,
                ],
                [
                    'id' => 'email',
                    'label' => 'Email Informasi Publik',
                    'ikon' => 'mail',
                    'nilai' => $nilai('email'),
                    'tipe' => 'email',
                    'terkunci' => false,
                    'verifikasi' => false,
                    'penuh' => false,
                ],
                [
                    'id' => 'alamat',
                    'label' => 'Alamat Kampus Pusat',
                    'ikon' => 'map-pin',
                    'nilai' => $nilai('alamat'),
                    'tipe' => 'textarea',
                    'terkunci' => false,
                    'verifikasi' => false,
                    'penuh' => true,
                ],
            ],
            'foto' => [
                [
                    'id' => 'foto_hero',
                    'chip' => 'Hero Utama',
                    'judul' => 'Foto Hero / Banner Utama',
                    'deskripsi' => 'Tampil pada bagian paling atas saat pengunjung pertama membuka website.',
                    'nilai' => $nilai('foto_hero', 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80'),
                ],
                [
                    'id' => 'foto_suasana',
                    'chip' => 'Tentang Lembaga',
                    'judul' => 'Foto Suasana & Mentorship',
                    'deskripsi' => 'Dokumentasi kegiatan belajar mengajar kelompok dan bimbingan tatap muka.',
                    'nilai' => $nilai('foto_suasana', 'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1200&q=80'),
                ],
                [
                    'id' => 'foto_banner',
                    'chip' => 'Banner Pendaftaran',
                    'judul' => 'Banner CTA Bawah',
                    'deskripsi' => 'Latar belakang visual pada bagian ajakan bergabung & pendaftaran formulir.',
                    'nilai' => $nilai('foto_banner', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=80'),
                ],
            ],
            'testimoni' => Testimonial::orderBy('id')->get()->map(fn (Testimonial $t): array => [
                'id' => $t->id,
                'inisial' => $t->inisial,
                'avatar' => $t->avatar,
                'nama' => $t->nama,
                'meta' => $t->meta,
                'rating' => $t->rating,
                'kutipan' => $t->kutipan,
                'kategori' => $t->kategori,
                'tayang' => (bool) $t->tayang,
            ])->all(),
        ]);
    }

    /**
     * Simpan identitas, foto landing page, dan testimoni sekaligus.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lembaga' => 'required|string|max:100',
            'slogan' => 'required|string|max:200',
            'whatsapp' => 'required|string|max:25',
            'email' => 'required|string|email|max:100',
            'alamat' => 'required|string|max:255',
            'foto_hero' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'foto_suasana' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'foto_banner' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'testimoni' => 'nullable|array',
            'testimoni.*.id' => 'nullable|integer',
            'testimoni.*.nama' => 'required|string|max:100',
            'testimoni.*.meta' => 'nullable|string|max:200',
            'testimoni.*.rating' => 'required|integer|between:1,5',
            'testimoni.*.kutipan' => 'required|string|max:1000',
            'testimoni.*.kategori' => 'required|string|in:Siswa Sukses,Wali Murid',
            'testimoni.*.tayang' => 'nullable|boolean',
            'testimoni_hapus' => 'nullable|array',
            'testimoni_hapus.*' => 'integer',
        ], [
            'nama_lembaga.required' => 'Nama lembaga wajib diisi.',
            'slogan.required' => 'Slogan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'alamat.required' => 'Alamat kampus wajib diisi.',
            'foto_hero.image' => 'Foto hero berupa gambar yang valid.',
            'foto_suasana.image' => 'Foto suasana berupa gambar yang valid.',
            'foto_banner.image' => 'Banner CTA berupa gambar yang valid.',
            'testimoni.*.nama.required' => 'Nama testimoni wajib diisi.',
            'testimoni.*.kutipan.required' => 'Kutipan testimoni wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($request, $validated): void {
                foreach (['nama_lembaga', 'slogan', 'whatsapp', 'email', 'alamat'] as $key) {
                    WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $validated[$key]]);
                }

                $this->simpanFoto($request, 'foto_hero', 'Foto utama landing page');
                $this->simpanFoto($request, 'foto_suasana', 'Foto suasana dan mentorship');
                $this->simpanFoto($request, 'foto_banner', 'Banner CTA pendaftaran');

                foreach ($validated['testimoni_hapus'] ?? [] as $id) {
                    Testimonial::whereKey($id)->delete();
                }

                foreach ($validated['testimoni'] ?? [] as $data) {
                    $this->simpanTestimoni($data);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        return back()->with('success', 'Perubahan berhasil disimpan dan langsung tampil di website publik.');
    }

    /**
     * Unggah satu slot foto landing page ke disk publik lalu catat path-nya.
     */
    private function simpanFoto(Request $request, string $key, string $deskripsi): void
    {
        if (! $request->hasFile($key)) {
            return;
        }

        $path = $request->file($key)->store('pengaturan-website', 'public');

        $lama = WebsiteSetting::where('key', $key)->value('value');
        if ($lama !== null && ! str_starts_with($lama, 'http') && Storage::disk('public')->exists($lama)) {
            Storage::disk('public')->delete($lama);
        }

        WebsiteSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $path, 'description' => $deskripsi],
        );
    }

    /**
     * Simpan satu testimoni: perbarui bila ada id, buat baru bila belum ada.
     */
    private function simpanTestimoni(array $data): void
    {
        $ada = isset($data['id']) ? Testimonial::find($data['id']) : null;

        $isi = [
            'inisial' => $this->inisialDari($data['nama']),
            'nama' => $data['nama'],
            'meta' => $data['meta'] ?? '',
            'rating' => (int) $data['rating'],
            'kutipan' => $data['kutipan'],
            'kategori' => $data['kategori'],
            'tayang' => (bool) ($data['tayang'] ?? true),
        ];

        if ($ada !== null) {
            $ada->update($isi);

            return;
        }

        Testimonial::create($isi + [
            'avatar' => $data['kategori'] === 'Wali Murid' ? 'bg-espresso text-white' : 'bg-palegold text-espresso',
            'diinput' => now()->toDateString(),
            'ekstra' => false,
        ]);
    }

    /**
     * Ambil dua huruf awal dari dua kata pertama nama, contoh: "Nabila Amanda" → "NA".
     */
    private function inisialDari(string $nama): string
    {
        $kata = array_values(array_filter(preg_split('/\s+/', trim($nama))));

        $inisial = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1));
        $inisial .= mb_strtoupper(mb_substr($kata[1] ?? '', 0, 1));

        return $inisial !== '' ? $inisial : '??';
    }
}
