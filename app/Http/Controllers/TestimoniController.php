<?php

namespace App\Http\Controllers;

use App\Http\Requests\TestimoniRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;

class TestimoniController extends Controller
{
    /**
     * Simpan testimoni yang dikirim pengunjung halaman beranda.
     *
     * Testimoni disimpan sebagai draf (tayang = false) dan baru ditampilkan
     * setelah tim memeriksanya lewat halaman pengaturan website.
     */
    public function store(TestimoniRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $kategori = $data['peran'] === 'Orang Tua / Wali' ? 'Wali Murid' : 'Siswa Sukses';

        Testimonial::create([
            'inisial' => $this->inisialDari($data['nama']),
            'avatar' => $kategori === 'Wali Murid' ? 'bg-espresso text-white' : 'bg-palegold text-espresso',
            'nama' => $data['nama'],
            'meta' => $data['pencapaian'],
            'rating' => $data['rating'],
            'kutipan' => $data['kutipan'],
            'diinput' => now()->toDateString(),
            'kategori' => $kategori,
            'peran' => $data['peran'],
            'program' => $data['program'],
            'tayang' => false,
            'ekstra' => false,
        ]);

        return redirect(route('home').'#tulis-testimoni')
            ->with('testimoni_terkirim', 'Terima kasih. Testimoni kamu sudah kami terima dan akan ditampilkan setelah diperiksa tim QUALIFY.');
    }

    /**
     * Awalan huruf dari nama penulis, mis. "Nadira Putri" menjadi "NP".
     */
    private function inisialDari(string $nama): string
    {
        $kata = array_values(array_filter(preg_split('/\s+/', trim($nama))));

        $inisial = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1));
        $inisial .= mb_strtoupper(mb_substr($kata[1] ?? '', 0, 1));

        return $inisial !== '' ? $inisial : '??';
    }
}
