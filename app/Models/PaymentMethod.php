<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    // Kita izinkan semua kolom diisi (mass assignment)
    protected $guarded = ['id'];
    
    // Atau kalau mau spesifik:
    // protected $fillable = ['nama_bank', 'nomor_rekening', 'atas_nama', 'logo', 'jenis', 'is_active'];
}