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
        // === [SOLUSI] ===
        // Baris ini akan menghapus tabel cicilans yang "nyangkut" / error sebelumnya
        // Supaya Laravel bisa membuatnya ulang dari nol dengan benar.
        Schema::dropIfExists('cicilans');

        Schema::create('cicilans', function (Blueprint $table) {
            $table->id();

            // Pastikan constrained mengarah ke 'pinjaman' (nama tabel yang benar di DB kamu)
            $table->foreignId('pinjaman_id')
                  ->constrained('pinjaman') 
                  ->onDelete('cascade');

            $table->integer('angsuran_ke'); 
            $table->decimal('jumlah_tagihan', 15, 2); 
            $table->date('jatuh_tempo');
            $table->date('tanggal_bayar')->nullable();
            
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'terlambat'])
                  ->default('belum_bayar');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cicilans');
    }
};