<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Simpanan; 
use App\Models\Pinjaman; // <--- INI YANG TADI KURANG (Wajib Ada)

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Cek Role: Jika Verifikator, lempar ke dashboard verifikator
        if ($user->role === 'verifikator') {
            return redirect()->route('verifikator.dashboard');
        }

        // 2. Hitung Total Simpanan
        $totalSimpanan = $user->simpanan()->sum('jumlah');

        // 3. Hitung Sisa Pinjaman (HANYA YANG DISETUJUI / APPROVED)
        $sisaPinjaman = Pinjaman::where('user_id', Auth::id())
                                ->where('status', 'approved') // <--- Filter biar yang ditolak gak ikut kehitung
                                ->sum('sisa_tagihan');

        // 4. Kirim data ke View
        return view('dashboard', compact('user', 'totalSimpanan', 'sisaPinjaman'));
    }
}