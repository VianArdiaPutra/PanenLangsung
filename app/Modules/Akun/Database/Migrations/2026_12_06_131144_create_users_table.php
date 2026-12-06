<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('peran', ['admin', 'petani', 'konsumen', 'distributor'])->default('konsumen');
            $table->string('telepon', 20)->nullable();
            $table->foreignId('kabupaten_kota_id')->nullable()->constrained('kabupaten_kota')->nullOnDelete();
            $table->text('alamat_lengkap')->nullable();
            $table->string('tautan_maps', 500)->nullable();
            $table->boolean('aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
