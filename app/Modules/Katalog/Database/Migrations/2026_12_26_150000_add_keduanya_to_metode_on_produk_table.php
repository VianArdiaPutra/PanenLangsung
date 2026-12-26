<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE produk MODIFY COLUMN metode ENUM('diantar_penjual', 'ambil_sendiri', 'keduanya') NOT NULL");
    }

    public function down(): void
    {
        DB::table('produk')->where('metode', 'keduanya')->update(['metode' => 'diantar_penjual']);
        DB::statement("ALTER TABLE produk MODIFY COLUMN metode ENUM('diantar_penjual', 'ambil_sendiri') NOT NULL");
    }
};
