<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            // unique: 1 pesanan hanya boleh punya 1 ulasan
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan');
            $table->foreignId('pembeli_id')->constrained('users');
            $table->foreignId('petani_id')->constrained('users');
            $table->foreignId('produk_id')->constrained('produk');
            $table->unsignedTinyInteger('rating'); // 1 sampai 5
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->index(['petani_id', 'rating']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
