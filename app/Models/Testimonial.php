<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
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
        'tayang',
        'ekstra',
    ];
}
