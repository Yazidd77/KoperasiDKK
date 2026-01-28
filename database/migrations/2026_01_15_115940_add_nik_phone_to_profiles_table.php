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
            // Cek dulu biar ga error kalau kolomnya udah ada
            if (!Schema::hasColumn('profiles', 'nik')) {
                $table->string('nik', 16)->unique()->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('profiles', 'no_hp')) {
                $table->string('no_hp', 15)->nullable()->after('nama_lengkap');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['nik', 'no_hp']);
        });
    }
};