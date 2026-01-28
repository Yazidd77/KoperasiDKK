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
        Schema::table('profiles', function (Blueprint $table) {
            // MENAMBAHKAN KOLOM FOTO
            // 'nullable' artinya boleh kosong (kalau user belum upload foto)
            // 'after' artinya kolom ini ditaruh setelah kolom alamat
            $table->string('foto')->nullable()->after('alamat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // MENGHAPUS KOLOM FOTO (jika migration dibatalkan)
            $table->dropColumn('foto');
        });
    }
};