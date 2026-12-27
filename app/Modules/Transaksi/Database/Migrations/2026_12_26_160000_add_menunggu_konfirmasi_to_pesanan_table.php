<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pesanan MODIFY COLUMN status ENUM('diajukan', 'diterima', 'ditolak', 'dikirim_atau_siap', 'menunggu_konfirmasi', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'diajukan'");

        Schema::table('pesanan', function (Blueprint $table) {
            $table->dateTime('petani_selesai_at')->nullable()->after('dikirim_at');
            $table->index(['status', 'petani_selesai_at']);
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropIndex(['status', 'petani_selesai_at']);
            $table->dropColumn('petani_selesai_at');
        });

        DB::table('pesanan')->where('status', 'menunggu_konfirmasi')->update(['status' => 'dikirim_atau_siap']);
        DB::statement("ALTER TABLE pesanan MODIFY COLUMN status ENUM('diajukan', 'diterima', 'ditolak', 'dikirim_atau_siap', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'diajukan'");
    }
};
