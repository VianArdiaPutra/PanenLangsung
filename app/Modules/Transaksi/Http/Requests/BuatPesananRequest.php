<?php

namespace App\Modules\Transaksi\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuatPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->bisaMemesan() === true;
    }

    public function rules(): array
    {
        return [
            'produk_id' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000'],
            'catatan_pembeli' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute terlalu panjang.',
        ];
    }

    public function attributes(): array
    {
        return [
            'produk_id' => 'Produk',
            'jumlah' => 'Jumlah',
            'catatan_pembeli' => 'Catatan untuk petani',
        ];
    }
}
