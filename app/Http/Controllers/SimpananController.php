<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Simpanan;
use App\Models\Pinjaman; // <--- WAJIB DITAMBAHKAN (Import Model Pinjaman)

class SimpananController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Mengambil data simpanan user yang sedang login
        $riwayatSimpanan = $user->simpanan()->orderBy('tanggal_bayar', 'desc')->get();

        $totalSaldo = $riwayatSimpanan->sum('jumlah');

        $saldoPokok    = $riwayatSimpanan->where('jenis_simpanan', 'pokok')->sum('jumlah');
        $saldoWajib    = $riwayatSimpanan->where('jenis_simpanan', 'wajib')->sum('jumlah');
        $saldoSukarela = $riwayatSimpanan->where('jenis_simpanan', 'sukarela')->sum('jumlah');

        return view('user.simpanan', compact(
            'riwayatSimpanan', 
            'totalSaldo', 
            'saldoPokok', 
            'saldoWajib', 
            'saldoSukarela'
        ));
    }


    // --- FUNCTION UNTUK AJAX (UBAH DISINI) ---
    // Sekarang mengambil data Pinjaman yang Disetujui
    public function getHistoryAnggota($id)
    {
        $riwayat = Pinjaman::where('user_id', $id)
                    ->where('status', 'approved') // <--- Filter hanya yang disetujui
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();

        return response()->json($riwayat);
    }
}