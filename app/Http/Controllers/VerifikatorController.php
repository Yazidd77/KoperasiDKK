<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Simpanan;
use App\Models\Pinjaman;

class VerifikatorController extends Controller
{
    // --- HALAMAN DASHBOARD ---
    public function index()
    {
        // 1. Statistik
        $totalAnggota = User::where('role', 'user')->where('status_akun', 'active')->count();
        $totalAset    = Simpanan::sum('jumlah');

        // 2. Ambil Daftar Pengajuan Pinjaman (Status Menunggu)
        $pengajuanPinjaman = Pinjaman::where('status', 'pending')
                            ->with('user.profile')
                            ->latest()
                            ->get();
        
        $pendingLoan  = $pengajuanPinjaman->count();

        // 3. Riwayat Simpanan Terakhir
        $recentSimpanan = Simpanan::with('user.profile')->latest()->take(5)->get();

        return view('verifikator.dashboard', compact(
            'totalAnggota', 
            'totalAset', 
            'pendingLoan', 
            'recentSimpanan',
            'pengajuanPinjaman'
        ));
    }

    // --- FITUR SIMPANAN ---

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

    // --- FITUR VERIFIKASI PINJAMAN ---

    // 1. Halaman List Verifikasi (Tabel Besar)
    public function verifikasiIndex()
    {
        $pengajuanPinjaman = Pinjaman::where('status', 'pending')
                            ->with(['user.profile', 'user.simpanan']) // Load simpanan untuk dihitung totalnya
                            ->orderBy('created_at', 'asc')
                            ->get();

        return view('verifikator.pinjaman.verifikasi', compact('pengajuanPinjaman'));
    }

    // 2. Aksi Terima (Approve)
    public function approve($id)
    {
       $pinjaman = Pinjaman::findOrFail($id);
       
       $pinjaman->status = 'approved';
       $pinjaman->tanggal_disetujui = now();
       $pinjaman->save();

       return back()->with('success', 'Pinjaman disetujui pada ' . now()->format('d M Y'));
    }

    // 3. Aksi Tolak (Reject)
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:255',
        ]);

        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->status = 'rejected';
        
        // Simpan alasan
        $pinjaman->alasan_penolakan = $request->alasan_penolakan; 
        
        $pinjaman->save();

        return back()->with('success', 'Pinjaman telah ditolak.');
    }
}