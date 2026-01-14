<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pinjaman;
use App\Models\Simpanan; // <--- PENTING: Import Model Simpanan

class PinjamanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pinjaman = Pinjaman::where('user_id', $user->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('user.pinjaman', compact('pinjaman'));
    }

    // --- BAGIAN INI YANG DIUBAH ---
    public function create()
    {
        $userId = Auth::id();

        // Cek apakah user memiliki minimal 1 data di tabel simpanan
        $hasSimpanan = Simpanan::where('user_id', $userId)->exists();

        // Jika BELUM punya simpanan, tolak dan kembalikan ke halaman index
        if (!$hasSimpanan) {
            return redirect()->route('pinjaman.index')
                ->with('error', 'Maaf, Anda belum bisa mengajukan pinjaman karena belum memiliki riwayat Simpanan. Silakan hubungi Bendahara.');
        }

        // Jika SUDAH punya, lanjut buka formulir
        return view('user.pinjaman_create');
    }
    // -----------------------------

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'jumlah_pengajuan' => 'required|numeric|min:500000|max:10000000',
            'durasi_bulan'     => 'required|numeric|min:1|max:36',
            'alasan'           => 'required|string|max:255',
        ]);
// 2. LOGIKA PERHITUNGAN BUNGA (1% Flat per Bulan)
        $pokok = $request->jumlah_pengajuan;
        $bungaPersen = 0.01; // 1%
        $durasi = $request->durasi_bulan;

        // Rumus: Bunga = Pokok x 1% x Durasi
        $totalBunga = $pokok * $bungaPersen * $durasi;
        
        // Total Hutang = Pokok + Total Bunga
        $totalTagihan = $pokok + $totalBunga;

        // 3. Simpan ke database
        Pinjaman::create([
            'user_id'           => Auth::id(),
            'jumlah_pengajuan'  => $pokok,
            'durasi_bulan'      => $durasi,
            'alasan'            => $request->alasan,
            'status'            => 'pending',
            
            // PERBAIKAN: Masukkan hasil hitungan ke sini
            'sisa_tagihan'      => $totalTagihan, 
            
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('pinjaman.index')->with('success', 'Pengajuan berhasil! Total tagihan Anda (termasuk bunga 1%) adalah Rp ' . number_format($totalTagihan, 0, ',', '.'));
    }
}