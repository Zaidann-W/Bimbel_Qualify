<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PendaftaranBuatAkunRequest extends FormRequest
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
            'siswa_name' => ['required', 'string', 'max:150'],
            'siswa_email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'siswa_phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]{8,15}$/'],
            'siswa_password' => ['required', 'string', 'min:8'],
            'siswa_password_confirmation' => ['required', 'string', 'same:siswa_password'],
            'class_group_id' => ['required', 'integer', 'exists:class_groups,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_name.required' => 'Nama siswa wajib diisi.',
            'siswa_email.required' => 'Email siswa wajib diisi.',
            'siswa_email.email' => 'Format email siswa tidak valid.',
            'siswa_email.unique' => 'Email siswa sudah terdaftar.',
            'siswa_phone.regex' => 'No. HP siswa harus 8-15 digit angka.',
            'siswa_password.required' => 'Password siswa wajib diisi.',
            'siswa_password.min' => 'Password siswa minimal 8 karakter.',
            'siswa_password_confirmation.same' => 'Konfirmasi password siswa tidak cocok.',
            'class_group_id.required' => 'Rombel / kelas siswa wajib dipilih.',
            'class_group_id.exists' => 'Rombel / kelas yang dipilih tidak tersedia.',
        ];
    }
}
