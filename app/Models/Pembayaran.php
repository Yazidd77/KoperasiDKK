<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BARIS INI AGAR TIDAK ERROR ---
    protected $table = 'pembayaran';
    // --------------------------------------------

    protected $guarded = ['id'];

    // Relasi ke Pinjaman
    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }
}