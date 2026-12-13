<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nama_toko', 150)->nullable()->after('tautan_maps');
            $table->string('nama_usaha', 150)->nullable()->after('nama_toko');
            $table->text('bio')->nullable()->after('nama_usaha');
            $table->unsignedInteger('kapasitas_min_kg')->nullable()->after('bio');
            $table->json('kategori_dicari')->nullable()->after('kapasitas_min_kg'); // daftar slug kategori
            $table->text('syarat_pasokan')->nullable()->after('kategori_dicari');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama_toko', 'nama_usaha', 'bio', 'kapasitas_min_kg', 'kategori_dicari', 'syarat_pasokan']);
        });
    }
};
