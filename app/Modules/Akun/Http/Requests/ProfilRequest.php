<?php

namespace App\Modules\Akun\Http\Requests;

use App\Modules\Akun\Contracts\DaftarKategoriProvider;
use App\Modules\Akun\Rules\TautanGoogleMaps;
use App\Modules\Akun\Services\TeleponNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'telepon' => TeleponNormalizer::normalisasi($this->input('telepon')),
            'tautan_maps' => trim((string) $this->input('tautan_maps')) ?: null,
        ]);

        // Checkbox yang semuanya dikosongkan tidak terkirim, jadi dianggap daftar kosong.
        if ($this->user()->adalah('distributor') && ! $this->has('kategori_dicari')) {
            $this->merge(['kategori_dicari' => []]);
        }
    }

    public function rules(): array
    {
        $peran = $this->user()->peran;

        // Admin tidak punya lapak, pesanan, atau data kontak: cukup nama.
        if ($peran === 'admin') {
            return ['name' => ['required', 'string', 'max:255']];
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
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
            // Petani wajib punya alamat karena dipakai untuk serah terima pesanan.
            'alamat_lengkap' => [$peran === 'petani' ? 'required' : 'nullable', 'string', 'max:500'],
            'tautan_maps' => ['nullable', 'url:http,https', 'max:500', new TautanGoogleMaps],
        ];

        if ($peran === 'petani') {
            $rules += [
                'nama_toko' => ['required', 'string', 'max:150'],
                'bio' => ['nullable', 'string', 'max:500'],
            ];
        }

        if ($peran === 'distributor') {
            $slugKategori = array_keys(app(DaftarKategoriProvider::class)->opsi());

            $rules += [
                'nama_usaha' => ['required', 'string', 'max:150'],
                'bio' => ['nullable', 'string', 'max:500'],
                'kapasitas_min_kg' => ['nullable', 'integer', 'min:1', 'max:1000000'],
                'kategori_dicari' => ['nullable', 'array'],
                'kategori_dicari.*' => [Rule::in($slugKategori)],
                'syarat_pasokan' => ['nullable', 'string', 'max:1000'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang.',
            'url' => ':attribute harus berupa tautan yang valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama',
            'telepon' => 'Nomor HP',
            'provinsi_id' => 'Provinsi',
            'kabupaten_kota_id' => 'Kabupaten/Kota',
            'alamat_lengkap' => 'Alamat lengkap',
            'tautan_maps' => 'Tautan Google Maps',
            'nama_toko' => 'Nama toko',
            'nama_usaha' => 'Nama usaha',
            'bio' => 'Bio',
            'kapasitas_min_kg' => 'Kapasitas minimal',
            'kategori_dicari' => 'Kategori yang dicari',
            'kategori_dicari.*' => 'Kategori yang dicari',
            'syarat_pasokan' => 'Syarat pasokan',
        ];
    }
}
