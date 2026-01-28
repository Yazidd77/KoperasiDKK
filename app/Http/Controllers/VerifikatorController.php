<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 
use App\Models\User;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Pembayaran;
use App\Models\Cicilan; 
use Carbon\Carbon;       

// === TAMBAHAN WAJIB (BIAR GAK ERROR) ===
use Illuminate\Support\Facades\Hash;          // Untuk enkripsi password
use Illuminate\Validation\Rules\Password;     // Untuk validasi password
// =======================================

class VerifikatorController extends Controller
{
    // ==========================
    // 1. DASHBOARD VERIFIKATOR
    // ==========================
    public function index()
    {
        // A. Statistik Utama
        // Perbaikan: Hitung Anggota + Verifikator (Kecuali Admin)
        $totalAnggota = User::where('role', '!=', 'admin')->where('status_akun', 'active')->count();
        $totalAset    = Simpanan::sum('jumlah'); 
        
        // B. Ambil Daftar Pengajuan Pinjaman (Hanya yang Pending)
        $pengajuanPinjaman = Pinjaman::where('status', 'pending')
                                    ->with('user.profile')
                                    ->latest()
                                    ->get();
        
        $pendingLoan  = $pengajuanPinjaman->count();

        // C. Riwayat Simpanan Terakhir
        $recentSimpanan = Simpanan::with('user.profile')->latest()->take(5)->get();

        // D. Daftar Anggota Terbaru (Tampilkan selain admin)
        $recentUsers = User::where('role', '!=', 'admin')
                            ->with('profile') 
                            ->latest()
                            ->take(5)
                            ->get();

        return view('verifikator.dashboard', compact(
            'totalAnggota', 
            'totalAset', 
            'pendingLoan', 
            'pengajuanPinjaman',
            'recentSimpanan',
            'recentUsers'
        ));
    }

    // ==========================
    // 2. MANAJEMEN SIMPANAN
    // ==========================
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

    // ==========================
    // 3. MANAJEMEN PINJAMAN
    // ==========================

    public function indexPinjaman()
    {
        $pinjaman = Pinjaman::where('status', 'pending') 
                            ->with(['user.profile', 'user.simpanan']) 
                            ->oldest() 
                            ->get();

        return view('verifikator.pinjaman.index', compact('pinjaman'));
    }

    public function verifikasiIndex()
    {
       return $this->indexPinjaman();
    }

    public function showPinjaman($id)
    {
        $pinjaman = Pinjaman::with(['user.profile', 'user.simpanan'])->findOrFail($id);
        
        $totalSimpananUser = $pinjaman->user->simpanan->sum('jumlah');
        $pinjamanAktifLain = Pinjaman::where('user_id', $pinjaman->user_id)
                                    ->where('id', '!=', $id) 
                                    ->whereIn('status', ['pending', 'approved'])
                                    ->count();

        return view('verifikator.pinjaman.show', compact('pinjaman', 'totalSimpananUser', 'pinjamanAktifLain'));
    }

    public function approvePinjaman($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        $bungaPersen = 0.02; 
        $totalBunga = $pinjaman->jumlah_pengajuan * $bungaPersen * $pinjaman->durasi_bulan;
        $totalTagihan = $pinjaman->jumlah_pengajuan + $totalBunga;

        $pinjaman->status = 'approved';
        $pinjaman->tanggal_disetujui = now();
        $pinjaman->sisa_tagihan = $totalTagihan; 
        $pinjaman->verifikator_id = Auth::id(); 
        $pinjaman->save();

        // GENERATE CICILAN
        $cicilanPerBulan = $totalTagihan / $pinjaman->durasi_bulan;
        $jatuhTempo = Carbon::now()->addMonth()->startOfMonth()->addDays(4); // Tanggal 5

        for ($i = 1; $i <= $pinjaman->durasi_bulan; $i++) {
            Cicilan::create([
                'pinjaman_id'    => $pinjaman->id,
                'angsuran_ke'    => $i,
                'jumlah_tagihan' => $cicilanPerBulan,
                'jatuh_tempo'    => $jatuhTempo->copy(),
                'status'         => 'belum_bayar'
            ]);

            $jatuhTempo->addMonth();
        }

        return redirect()->route('verifikator.pinjaman.index')
                         ->with('success', 'Pinjaman disetujui! Tagihan & Jadwal Cicilan berhasil dibuat.');
    }

    public function rejectPinjaman(Request $request, $id)
    {
        $request->validate(['alasan' => 'required|string|max:255']);

        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->status = 'rejected';
        $pinjaman->alasan_penolakan = $request->alasan; 
        $pinjaman->save();

        return redirect()->route('verifikator.pinjaman.index')
                         ->with('success', 'Pinjaman ditolak.');
    }

    // ==========================
    // 4. VERIFIKASI PEMBAYARAN
    // ==========================

    public function indexPembayaran()
    {
        $pembayaran = Pembayaran::with(['pinjaman.user.profile'])
                                ->where('status', 'pending')
                                ->latest()
                                ->get();

        return view('verifikator.pembayaran.index', compact('pembayaran'));
    }

    public function approvePembayaran($id)
    {
        $bayar = Pembayaran::with('pinjaman')->findOrFail($id);

        $bayar->status = 'verified';
        $bayar->save();

        if ($bayar->cicilan_id) {
            $cicilan = Cicilan::find($bayar->cicilan_id);
            if ($cicilan) {
                $cicilan->status = 'lunas';
                $cicilan->tanggal_bayar = now();
                $cicilan->save();
            }
        }

        $pinjaman = $bayar->pinjaman;
        $pinjaman->sisa_tagihan -= $bayar->jumlah_bayar;
        
        if ($pinjaman->sisa_tagihan < 0) {
            $pinjaman->sisa_tagihan = 0;
        }
        
        if ($pinjaman->sisa_tagihan <= 100) { 
            $pinjaman->status = 'lunas'; 
        }

        $pinjaman->save();

        return redirect()->back()->with('success', 'Pembayaran diterima, cicilan diperbarui & saldo dikurangi.');
    }

    public function rejectPembayaran($id)
    {
        $bayar = Pembayaran::findOrFail($id);
        $bayar->status = 'rejected';
        $bayar->save();
        
        return redirect()->back()->with('success', 'Pembayaran ditolak.');
    }

    // ==========================
    // 5. PENGATURAN PROFIL
    // ==========================
    
    public function settings()
    {
        $user = Auth::user();
        return view('verifikator.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'no_hp' => 'required|numeric',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|max:2048',
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => ['nullable', 'confirmed', Password::defaults()], // AMAN: Sudah di-import di atas
        ]);

        // LOGIKA UPLOAD FOTO
        if ($request->hasFile('foto')) {
            if ($user->profile->foto) {
                Storage::disk('public')->delete('fotos/' . $user->profile->foto);
            }
            $path = $request->file('foto')->store('fotos', 'public');
            $user->profile->update(['foto' => basename($path)]);
        }

        // UPDATE BIODATA
        $user->profile->update([
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        // LOGIKA GANTI PASSWORD
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password) // AMAN: Hash sudah di-import di atas
            ]);
        }

        return back()->with('success', 'Pengaturan akun berhasil diperbarui.');
    }
}