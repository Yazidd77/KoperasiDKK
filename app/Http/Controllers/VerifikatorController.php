<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Simpanan;
use App\Models\Pinjaman; // Pastikan Model Pinjaman di-import

class VerifikatorController extends Controller
{
    // Halaman Dashboard Verifikator
    public function index()
    {
        // 1. Statistik
        $totalAnggota = User::where('role', 'user')->where('status_akun', 'active')->count();
        $totalAset    = Simpanan::sum('jumlah');

        // 2. Ambil Daftar Pengajuan Pinjaman (Status Menunggu)
        $pengajuanPinjaman = Pinjaman::where('status', 'pending')
                            ->with('user.profile') // Eager loading relasi
                            ->latest()
                            ->get();
        
        // 3. Hitung jumlah pengajuan (untuk badge/angka di card)
        $pendingLoan  = $pengajuanPinjaman->count();

        // 4. Riwayat Simpanan Terakhir
        $recentSimpanan = Simpanan::with('user.profile')->latest()->take(5)->get();

        return view('verifikator.dashboard', compact(
            'totalAnggota', 
            'totalAset', 
            'pendingLoan', 
            'recentSimpanan',
            'pengajuanPinjaman' // Kirim data pengajuan ke view
        ));
    }

    // --- FITUR 1: INPUT SIMPANAN MANUAL ---

    public function createSimpanan()
    {
        $users = User::with('profile')
                    ->where('role', 'user')
                    ->where('status_akun', 'active')
                    ->get();

        return view('verifikator.simpanan.create', compact('users'));
    }

    public function storeSimpanan(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
            'jumlah'         => 'required|numeric|min:1000',
            'tanggal_bayar'  => 'required|date',
            'metode_bayar'   => 'required|string',
            'keterangan'     => 'nullable|string',
        ]);

        Simpanan::create([
            'user_id'        => $request->user_id,
            'jenis_simpanan' => $request->jenis_simpanan,
            'jumlah'         => $request->jumlah,
            'tanggal_bayar'  => $request->tanggal_bayar,
            'metode_bayar'   => $request->metode_bayar,
            'keterangan'     => $request->keterangan,
            'status'         => 'verified',
        ]);

        return redirect()->route('verifikator.dashboard')->with('success', 'Simpanan berhasil dicatat!');
    }

    // --- FITUR 2: APPROVAL PINJAMAN (BARU) ---

    // Fungsi untuk Menyetujui Pinjaman
    public function approve($id)
    {
       $pinjaman = Pinjaman::findOrFail($id);
        
        // Update Status dan Tanggal
        $pinjaman->status = 'approved';
        $pinjaman->tanggal_disetujui = now(); // Catat tanggal hari ini
        $pinjaman->save();

        return back()->with('success', 'Pinjaman disetujui pada ' . now()->format('d M Y'));
    }

    // Fungsi untuk Menolak Pinjaman
    public function reject(Request $request, $id)
    {
        // Validasi input
    $request->validate([
        'alasan_penolakan' => 'required|string|max:255',
    ]);

    $pinjaman = Pinjaman::findOrFail($id);
    $pinjaman->status = 'rejected';
    
    // Ambil alasan dari $request
    $pinjaman->alasan_penolakan = $request->alasan_penolakan; 
    
    $pinjaman->save();

    return back()->with('success', 'Pinjaman telah ditolak.');
    }

    // Method baru untuk halaman Full List Verifikasi
    public function verifikasiIndex()
    {
        $pengajuanPinjaman = Pinjaman::where('status', 'pending')
                            // TAMBAHKAN 'user.simpanan' DI SINI
                            ->with(['user.profile', 'user.simpanan']) 
                            ->orderBy('created_at', 'asc')
                            ->get();

        return view('verifikator.pinjaman.verifikasi', compact('pengajuanPinjaman'));
    }
}