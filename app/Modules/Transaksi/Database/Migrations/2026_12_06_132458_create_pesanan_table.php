<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();

            // 1 pesanan = 1 produk
            $table->foreignId('pembeli_id')->constrained('users');
            $table->foreignId('petani_id')->constrained('users');
            $table->foreignId('produk_id')->constrained('produk');

            $table->unsignedInteger('jumlah');
            $table->unsignedBigInteger('total_harga');
            $table->enum('status', [
                'diajukan',
                'diterima',
                'ditolak',
                'dikirim_atau_siap',
                'selesai',
                'dibatalkan',
            ])->default('diajukan');
            $table->text('catatan_pembeli')->nullable();
            $table->text('alasan')->nullable();

            // Snapshot data produk saat pesanan dibuat
            $table->string('snap_nama', 150);
            $table->unsignedInteger('snap_harga');
            $table->string('snap_satuan', 30);
            $table->string('snap_foto')->nullable();
            $table->enum('snap_metode', ['diantar_penjual', 'ambil_sendiri']);
            $table->dateTime('snap_batas_segar')->nullable();

            // Pengiriman dan waktu status
            $table->dateTime('perkiraan_tiba')->nullable();
            $table->unsignedTinyInteger('jumlah_perpanjangan')->default(0);
            $table->dateTime('diterima_at')->nullable();
            $table->dateTime('selesai_at')->nullable();
            $table->timestamps();

            $table->index(['pembeli_id', 'status']);
            $table->index(['petani_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
