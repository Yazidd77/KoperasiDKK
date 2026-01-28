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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            
            // Nama Bank / Provider (misal: BRI, BCA, GoPay, QRIS)
            $table->string('nama_bank'); 
            
            // Nomor Rekening (Boleh kosong/nullable karena QRIS tidak punya nomor)
            $table->string('nomor_rekening')->nullable(); 
            
            // Atas Nama (misal: Koperasi DKK Semarang)
            $table->string('atas_nama'); 
            
            // Lokasi file gambar logo (misal: images/banks/bri.png)
            $table->string('logo'); 
            
            // Pembeda logika tampilan (Bank vs QRIS tampilannya beda)
            $table->enum('jenis', ['bank', 'ewallet', 'qris']); 
            
            // Status aktif/tidak (biar bisa dimatikan sementara tanpa dihapus)
            $table->boolean('is_active')->default(true); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};