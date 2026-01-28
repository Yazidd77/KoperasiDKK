<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('pinjaman', function (Blueprint $table) {
        // Kolom text, boleh kosong (nullable) karena kalau diterima kan ga ada alasan penolakan
        $table->text('alasan_penolakan')->nullable()->after('status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            //
        });
    }
};
