<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    protected $table = 'pinjaman';

    // IZINKAN KOLOM INI AGAR BISA DIUPDATE
    protected $fillable = [
        'user_id',
        'jumlah_pengajuan',
        'durasi_bulan',
        'tanggal_pengajuan',
        'alasan',
        'status',
        'dokumen_pendukung',             
        'alasan_penolakan',   // <--- WAJIB ADA (Untuk fitur tolak)
        'tanggal_disetujui'   // <--- WAJIB ADA (Untuk fitur setuju)
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu Pinjaman punya Banyak Cicilan
    public function cicilans()
    {
        return $this->hasMany(Cicilan::class, 'pinjaman_id');
    }
}