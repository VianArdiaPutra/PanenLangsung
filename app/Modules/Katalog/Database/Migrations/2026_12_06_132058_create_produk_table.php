<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('petani_id')->constrained('users');
            $table->foreignId('kategori_produk_id')->constrained('kategori_produk');
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga');
            $table->unsignedInteger('harga_normal')->nullable();
            $table->string('satuan', 30);
            $table->string('foto')->nullable();
            $table->enum('metode', ['diantar_penjual', 'ambil_sendiri']);
            $table->unsignedInteger('stok_tersedia')->default(0);
            $table->unsignedInteger('stok_tercadang')->default(0);
            $table->boolean('is_surplus')->default(false);
            $table->enum('alasan_surplus', ['cepat_rusak', 'tidak_lolos_grade', 'kelebihan_panen'])->nullable();
            $table->dateTime('batas_segar')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['is_surplus', 'aktif', 'batas_segar']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
