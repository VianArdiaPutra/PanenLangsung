<?php

namespace App\Modules\Akun\Http\Requests\Auth;

use App\Modules\Akun\Services\TeleponNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Nomor HP dinormalisasi ke 628... sebelum divalidasi. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'telepon' => TeleponNormalizer::normalisasi($this->input('telepon')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                config('platform.email.validasi_dns', true) ? 'email:rfc,dns' : 'email:rfc',
                'max:255',
                'unique:users,email',
            ],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            // admin dan petani tidak bisa dipilih di registrasi (petani lewat Buka Lapak)
            'peran' => ['required', Rule::in(['konsumen', 'distributor'])],
            'telepon' => ['bail', 'required', function (string $atribut, mixed $nilai, \Closure $gagal) {
                if (! TeleponNormalizer::valid($nilai)) {
                    $gagal('Nomor HP tidak valid. Contoh: 081234567890.');
                }
            }],
            'provinsi_id' => ['required', 'exists:provinsi,id'],
            'kabupaten_kota_id' => [
                'required',
                Rule::exists('kabupaten_kota', 'id')->where('provinsi_id', $this->input('provinsi_id')),
            ],
            'setuju' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'max' => ':attribute terlalu panjang.',
            'in' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'accepted' => 'Anda harus menyetujui Syarat & Ketentuan.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama',
            'email' => 'Email',
            'password' => 'Kata sandi',
            'peran' => 'Peran',
            'telepon' => 'Nomor HP',
            'provinsi_id' => 'Provinsi',
            'kabupaten_kota_id' => 'Kabupaten/Kota',
        ];
    }
}
