<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cicilan extends Model
{
    use HasFactory;

    // === [SOLUSI EROR MASS ASSIGNMENT] ===
    // Kita harus mendaftarkan nama-nama kolom yang boleh diisi datanya
    protected $fillable = [
        'pinjaman_id',
        'angsuran_ke',
        'jumlah_tagihan',
        'jatuh_tempo',
        'tanggal_bayar',
        'status',
    ];

    // Relasi ke tabel Pinjaman (Opsional tapi bagus untuk nanti)
    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }
}