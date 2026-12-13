<?php

namespace App\Modules\Akun\Http\Requests;

use App\Modules\Akun\Rules\TautanGoogleMaps;
use Illuminate\Foundation\Http\FormRequest;

class BukaLapakRequest extends FormRequest
{
    /** Konsumen yang membuka lapak. Petani dibolehkan agar klik ganda tidak berujung 403. */
    public function authorize(): bool
    {
        return in_array($this->user()?->peran, ['konsumen', 'petani'], true);
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['tautan_maps' => trim((string) $this->input('tautan_maps')) ?: null]);
    }

    public function rules(): array
    {
        return [
            'nama_toko' => ['required', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:500'],
            'alamat_lengkap' => ['required', 'string', 'max:500'],
            'tautan_maps' => ['nullable', 'url:http,https', 'max:500', new TautanGoogleMaps],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang.',
            'url' => ':attribute harus berupa tautan yang valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_toko' => 'Nama toko',
            'bio' => 'Bio',
            'alamat_lengkap' => 'Alamat lengkap',
            'tautan_maps' => 'Tautan Google Maps',
        ];
    }
}
