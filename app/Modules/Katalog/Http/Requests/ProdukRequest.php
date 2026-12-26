<?php

namespace App\Modules\Katalog\Http\Requests;

use App\Modules\Katalog\Models\Produk;
use App\Modules\Katalog\Services\ProdukGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->adalah('petani')) {
            return false;
        }

        // Produk milik petani lain dianggap tidak ada.
        abort_if($this->produk() && $this->produk()->petani_id !== $user->id, 404);

        return true;
    }

    /** Produk yang sedang diedit, null saat tambah. */
    private function produk(): ?Produk
    {
        $produk = $this->route('produk');

        return $produk instanceof Produk ? $produk : null;
    }

    protected function prepareForValidation(): void
    {
        $surplus = $this->boolean('is_surplus');

        $this->merge([
            'is_surplus' => $surplus,
            'aktif' => $this->boolean('aktif'),
            // Isian khusus surplus dikosongkan bila sakelar mati.
            'harga_normal' => $surplus ? $this->input('harga_normal') : null,
            'alasan_surplus' => $surplus ? $this->input('alasan_surplus') : null,
            'batas_segar' => $surplus ? $this->input('batas_segar') : null,
        ]);
    }

    public function rules(): array
    {
        $surplus = $this->boolean('is_surplus');

        return [
            'kategori_produk_id' => ['required', Rule::exists('kategori_produk', 'id')],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'satuan' => ['required', Rule::in(config('platform.satuan'))],
            'harga' => ['required', 'integer', 'min:100', 'max:100000000'],
            'harga_normal' => [Rule::requiredIf($surplus), 'nullable', 'integer', 'min:100', 'max:100000000'],
            'stok_tersedia' => ['required', 'integer', 'min:0', 'max:1000000'],
            'tanggal_panen' => ['required', 'date', 'before_or_equal:today'],
            'metode' => ['required', Rule::in(['diantar_penjual', 'ambil_sendiri', 'keduanya'])],
            'foto' => [
                $this->produk() ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:' . config('platform.produk.foto_maks_kb'),
            ],
            'is_surplus' => ['boolean'],
            'alasan_surplus' => [Rule::requiredIf($surplus), 'nullable', Rule::in(config('platform.surplus.alasan'))],
            'batas_segar' => [Rule::requiredIf($surplus), 'nullable', 'date', 'after:now'],
            'aktif' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            // Diskon surplus minimal sesuai config.
            if ($this->boolean('is_surplus') && ! $v->errors()->hasAny(['harga', 'harga_normal'])) {
                $min = (int) config('platform.surplus.diskon_minimal_persen');
                $maks = (int) floor((int) $this->input('harga_normal') * (100 - $min) / 100);

                if ((int) $this->input('harga') > $maks) {
                    $v->errors()->add(
                        'harga',
                        "Harga surplus harus diskon minimal {$min}% dari harga normal (maksimal Rp " . number_format($maks, 0, ',', '.') . ').'
                    );
                }
            }

            // Satuan dikunci selama produk masih terikat pesanan aktif.
            $produk = $this->produk();

            if ($produk && $this->input('satuan') !== $produk->satuan && app(ProdukGuard::class)->terikatPesananAktif($produk)) {
                $v->errors()->add('satuan', 'Satuan tidak dapat diubah selama masih ada pesanan aktif untuk produk ini.');
            }
        });
    }

    /** Data siap simpan. Foto diproses terpisah oleh ImageService. */
    public function atribut(): array
    {
        return $this->safe()->except('foto');
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'date' => ':attribute bukan tanggal yang valid.',
            'in' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WebP.',
            'before_or_equal' => ':attribute tidak boleh di masa depan.',
            'after' => ':attribute harus di masa depan.',
            'foto.max' => 'Ukuran foto maksimal ' . (int) (config('platform.produk.foto_maks_kb') / 1024) . ' MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_produk_id' => 'Kategori',
            'nama' => 'Nama produk',
            'deskripsi' => 'Deskripsi',
            'satuan' => 'Satuan',
            'harga' => 'Harga',
            'harga_normal' => 'Harga normal',
            'stok_tersedia' => 'Stok',
            'tanggal_panen' => 'Tanggal panen',
            'metode' => 'Metode serah terima',
            'foto' => 'Foto',
            'alasan_surplus' => 'Alasan surplus',
            'batas_segar' => 'Batas segar',
        ];
    }
}
