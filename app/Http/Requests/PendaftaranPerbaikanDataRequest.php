<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi data yang dapat diperbaiki oleh wali saat status
 * pendaftaran adalah "perlu_perbaikan". Berkas rapor tetap
 * wajib diupload ulang, sedangkan field data pribadi bersifat
 * opsional (hanya field yang diisi yang akan diperbarui).
 */
class PendaftaranPerbaikanDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Berkas dokumen tetap wajib diupload ulang.
            'rapor_ganjil' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'rapor_genap' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            // Data pribadi siswa (opsional, hanya yang diisi akan diupdate).
            'nama_lengkap' => ['nullable', 'string', 'max:150'],
            'nama_panggilan' => ['nullable', 'string', 'max:50'],
            'tanggal_lahir' => ['nullable', 'date'],
            'asal_sekolah' => ['nullable', 'string', 'max:255'],
            'wa_siswa' => ['nullable', 'string', 'regex:/^[0-9]{8,15}$/'],
            'email' => ['nullable', 'string', 'email', 'max:190'],
            'alamat' => ['nullable', 'string'],
            'nisn' => ['nullable', 'string', 'max:20'],

            // Data orang tua / wali (opsional, hanya yang diisi akan diupdate).
            'nama_wali' => ['nullable', 'string', 'max:150'],
            'wa_wali' => ['nullable', 'string', 'regex:/^[0-9]{8,15}$/'],
            'wa_grup' => ['nullable', 'string', 'regex:/^[0-9]{8,15}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'rapor_ganjil.required' => 'Berkas rapor semester ganjil wajib diunggah.',
            'rapor_ganjil.mimes' => 'Berkas rapor harus berformat PDF, JPG, atau PNG.',
            'rapor_ganjil.max' => 'Ukuran berkas maksimal 5MB.',
            'rapor_genap.required' => 'Berkas rapor semester genap wajib diunggah.',
            'rapor_genap.mimes' => 'Berkas rapor harus berformat PDF, JPG, atau PNG.',
            'rapor_genap.max' => 'Ukuran berkas maksimal 5MB.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 150 karakter.',
            'nama_panggilan.max' => 'Nama panggilan maksimal 50 karakter.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'asal_sekolah.max' => 'Asal sekolah maksimal 255 karakter.',
            'wa_siswa.regex' => 'No. WA siswa harus berisi 8-15 digit angka.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 190 karakter.',
            'nisn.max' => 'NISN maksimal 20 karakter.',
            'nama_wali.max' => 'Nama orang tua / wali maksimal 150 karakter.',
            'wa_wali.regex' => 'No. WA wali harus berisi 8-15 digit angka.',
            'wa_grup.regex' => 'No. WhatsApp grup harus berisi 8-15 digit angka.',
        ];
    }
}
