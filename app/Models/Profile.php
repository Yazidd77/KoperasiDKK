<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

<<<<<<< HEAD
    // KITA GANTI $guarded JADI $fillable AGAR LEBIH AMAN DAN JELAS
    // protected $guarded = ['id']; 

=======
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
<<<<<<< HEAD
        'no_hp',
        'alamat',
        'foto', 
=======
        'jenis_kelamin',
        'unit_kerja',
        'no_hp',
        'alamat',
        'nama_bank',
        'nomor_rekening',
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}