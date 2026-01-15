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
        Schema::table('users', function (Blueprint $table) {
            // Kita tambahkan kolom boolean (benar/salah)
            // default(false) artinya: User baru otomatis dianggap BELUM setup (0)
            // after('password') artinya: Letakkan kolom ini setelah kolom password biar rapi
            $table->boolean('is_setup_completed')->default(false)->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kalau migrasi dibatalkan (rollback), hapus kolom ini
            $table->dropColumn('is_setup_completed');
        });
    }
};