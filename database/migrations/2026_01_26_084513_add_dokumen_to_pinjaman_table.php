<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            // Menambahkan kolom dokumen_pendukung (boleh kosong/nullable)
            // diletakkan setelah kolom 'alasan'
            $table->string('dokumen_pendukung')->nullable()->after('alasan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            // Menghapus kolom ini kalau nanti di-rollback
            $table->dropColumn('dokumen_pendukung');
        });
    }
};