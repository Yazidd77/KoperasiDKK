<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        // 1. HAPUS DATA LAMA (Reset)
        // Ini biar kalau dijalankan ulang, data BRI yang lama hilang & diganti Bank Jateng
        PaymentMethod::truncate();

        // 2. INPUT DATA BARU (Bank Jateng)
        PaymentMethod::create([
            'nama_bank' => 'Bank Jateng',
            'nomor_rekening' => '1-002-33445-5', // Masukkan nomor rekening asli koperasi
            'atas_nama' => 'Koperasi DKK Semarang',
            'logo' => 'images/banks/bank_jateng.png', // Pastikan file gambar ada
            'jenis' => 'bank',
            'is_active' => true,
        ]);

        // 3. INPUT QRIS (Opsional, biar ada pilihan lain)
        PaymentMethod::create([
            'nama_bank' => 'QRIS',
            'nomor_rekening' => null, 
            'atas_nama' => 'Koperasi DKK Merchant',
            'logo' => 'images/banks/qris.png',
            'jenis' => 'qris',
            'is_active' => true,
        ]);
    }
}