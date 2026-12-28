<?php

namespace App\Modules\Akun\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GantiEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                config('platform.email.validasi_dns', true) ? 'email:rfc,dns' : 'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'max' => ':attribute terlalu panjang.',
            'unique' => ':attribute sudah dipakai akun lain.',
            'current_password' => 'Kata sandi saat ini salah.',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'Email baru',
            'password' => 'Kata sandi saat ini',
        ];
    }
}
