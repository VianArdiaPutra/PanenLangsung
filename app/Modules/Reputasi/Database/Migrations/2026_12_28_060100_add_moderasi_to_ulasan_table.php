<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->timestamp('disembunyikan_at')->nullable()->after('komentar');
            $table->string('alasan_moderasi', 255)->nullable()->after('disembunyikan_at');
        });
    }

    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->dropColumn(['disembunyikan_at', 'alasan_moderasi']);
        });
    }
};
