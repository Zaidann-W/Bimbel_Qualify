<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    /**
     * Peran penulis yang diterima pada formulir testimoni halaman publik.
     *
     * @var array<int, string>
     */
    public const PERAN = [
        'Siswa SD',
        'Siswa SMP',
        'Siswa SMA',
        'Alumni / PTN',
        'Orang Tua / Wali',
    ];

    /**
     * Program belajar yang bisa dipilih penulis pada formulir testimoni.
     *
     * @var array<int, string>
     */
    public const PROGRAM = [
        'Sekolah Dasar (SD)',
        'Sekolah Menengah Pertama (SMP) & ASPD',
        'Sekolah Menengah Atas (SMA) & UTBK',
        'Alumni & Persiapan Ujian Mandiri',
        'Klinik PR & Pendampingan Harian',
    ];

    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'inisial',
        'avatar',
        'nama',
        'meta',
        'rating',
        'kutipan',
        'diinput',
        'kategori',
        'peran',
        'program',
        'tayang',
        'ekstra',
    ];
}
