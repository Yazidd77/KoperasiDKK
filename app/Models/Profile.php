<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // KITA GANTI $guarded JADI $fillable AGAR LEBIH AMAN DAN JELAS
    // protected $guarded = ['id']; 

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'no_hp',
        'alamat',
        'foto', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}