<?php

namespace App\Modules\Akun\Contracts;

/** Kontrak Akun ke Katalog: Akun butuh daftar kategori tanpa membaca tabel Katalog langsung. */
interface DaftarKategoriProvider
{
    /** @return array<string, string> slug => nama kategori */
    public function opsi(): array;
}
