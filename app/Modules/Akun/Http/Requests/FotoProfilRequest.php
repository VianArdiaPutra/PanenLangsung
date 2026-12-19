<?php

namespace App\Modules\Akun\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FotoProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:' . config('platform.avatar.maks_kb')],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Pilih foto terlebih dahulu.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal ' . (int) (config('platform.avatar.maks_kb') / 1024) . ' MB.',
        ];
    }

    public function attributes(): array
    {
        return ['foto' => 'Foto'];
    }
}
