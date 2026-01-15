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

        // --- CEK 1: APAKAH ADA PENGAJUAN YANG MASIH GANTUNG (PENDING)? ---
        $cekPending = Pinjaman::where('user_id', $userId)
                              ->where('status', 'pending')
                              ->exists();

        // Jika ada yang pending, tolak dan tendang balik
        if ($cekPending) {
            return redirect()->route('pinjaman.index')
                ->with('error', 'Mohon maaf, Anda tidak dapat mengajukan pinjaman baru karena masih ada pengajuan sebelumnya yang berstatus "Menunggu". Harap tunggu konfirmasi Verifikator.');
        }

        // --- CEK 2: APAKAH PUNYA SIMPANAN? (Kodingan sebelumnya) ---
        $hasSimpanan = Simpanan::where('user_id', $userId)->exists();

        if (!$hasSimpanan) {
            return redirect()->route('pinjaman.index')
                ->with('error', 'Maaf, Anda belum bisa mengajukan pinjaman karena belum memiliki riwayat Simpanan. Silakan hubungi Bendahara.');
        }

        // Jika lolos kedua pengecekan, silakan masuk
        return view('user.pinjaman_create');
    }
    // -----------------------------

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'jumlah_pengajuan' => 'required|numeric|min:500000|max:10000000',
            'durasi_bulan'     => 'required|numeric|min:1|max:36',
            'alasan'           => 'required|string|max:36',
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