<?php

namespace App\Http\Requests;

use App\Models\Testimonial;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TestimoniRequest extends FormRequest
{
    /**
     * Kunci tas error khusus supaya pesan gagal validasi hanya tampil
     * di dalam formulir testimoni, bukan di banner atas halaman publik.
     */
    protected $errorBag = 'testimoni';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'anti_spam_honeypot' => ['nullable', 'max:0'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'peran' => ['required', 'string', Rule::in(Testimonial::PERAN)],
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'pencapaian' => ['required', 'string', 'min:2', 'max:200'],
            'program' => ['required', 'string', Rule::in(Testimonial::PROGRAM)],
            'kutipan' => ['required', 'string', 'min:15', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'anti_spam_honeypot.max' => 'Validasi keamanan gagal. Silakan coba lagi.',
            'rating.required' => 'Tingkat kepuasan wajib dipilih.',
            'rating.integer' => 'Tingkat kepuasan harus berupa angka 1 sampai 5.',
            'rating.between' => 'Tingkat kepuasan harus berupa angka 1 sampai 5.',
            'peran.required' => 'Peran / status penulis wajib dipilih.',
            'peran.in' => 'Peran / status penulis tidak dikenal.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 2 karakter.',
            'nama.max' => 'Nama lengkap maksimal 100 karakter.',
            'pencapaian.required' => 'Pencapaian / asal sekolah wajib diisi.',
            'pencapaian.min' => 'Pencapaian / asal sekolah minimal 2 karakter.',
            'pencapaian.max' => 'Pencapaian / asal sekolah maksimal 200 karakter.',
            'program.required' => 'Program yang diikuti wajib dipilih.',
            'program.in' => 'Program yang diikuti tidak dikenal.',
            'kutipan.required' => 'Cerita / testimoni wajib diisi.',
            'kutipan.min' => 'Cerita / testimoni minimal 15 karakter.',
            'kutipan.max' => 'Cerita / testimoni maksimal 1000 karakter.',
        ];
    }

    /**
     * Kembali ke bagian formulir testimoni agar pesan error terbaca pengunjung.
     */
    protected function getRedirectUrl(): string
    {
        return route('home').'#tulis-testimoni';
    }
}
