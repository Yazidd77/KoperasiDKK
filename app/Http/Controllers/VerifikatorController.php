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
<<<<<<< HEAD
        $totalAset    = Simpanan::sum('jumlah');
=======
        $totalAset    = Simpanan::sum('jumlah'); 
        $pendingLoan  = Pinjaman::where('status', 'pending')->count(); 
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900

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

<<<<<<< HEAD
    // --- FITUR SIMPANAN ---

=======
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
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

<<<<<<< HEAD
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

    // --- FITUR PENGATURAN PROFIL (BARU) ---
    // Ini adalah kode tambahan untuk fitur Settings Bendahara

    public function settings()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        
        // Tampilkan view settings khusus verifikator
        return view('verifikator.settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
       $user = Auth::user();

        // 1. Validasi
        $request->validate([
            'no_hp'  => 'required|numeric',
            'alamat' => 'required|string|max:255',
            'foto'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $dataUpdate = [
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        // 2. Cek Upload Foto
        if ($request->hasFile('foto')) {
            
            // Hapus foto lama (Wajib pakai disk 'public' agar ketemu)
            if ($user->profile->foto) {
                // Cek apakah file ada di disk public
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists('fotos/' . $user->profile->foto)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete('fotos/' . $user->profile->foto);
                }
            }

            // Simpan foto baru
            $filename = time() . '_' . $request->file('foto')->getClientOriginalName();
            
            // --- PERBAIKAN DI SINI ---
            // Kita paksa simpan ke disk 'public' agar masuk ke storage/app/public/fotos
            // Format: storeAs(nama_folder, nama_file, nama_disk)
            $request->file('foto')->storeAs('fotos', $filename, 'public');

            $dataUpdate['foto'] = $filename;
        }

        $user->profile->update($dataUpdate);

        return redirect()->back()->with('success', 'Profil dan Foto berhasil diperbarui!');
=======
    public function indexPinjaman()
    {
        $pinjaman = Pinjaman::with('user.profile')
                            ->where('status', 'pending')
                            ->orderBy('created_at', 'asc')
                            ->get();

        return view('verifikator.pinjaman.index', compact('pinjaman'));
    }

    public function showPinjaman($id)
    {
        $pinjaman = Pinjaman::with(['user.profile', 'user.simpanan'])->findOrFail($id);

        $totalSimpananUser = $pinjaman->user->simpanan->sum('jumlah');
        
        $pinjamanAktifLain = Pinjaman::where('user_id', $pinjaman->user_id)
                                     ->where('status', 'approved')
                                     ->where('sisa_tagihan', '>', 0)
                                     ->count();

        return view('verifikator.pinjaman.show', compact('pinjaman', 'totalSimpananUser', 'pinjamanAktifLain'));
    }

    public function approvePinjaman($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        
        $pinjaman->update([
            'status' => 'approved',
            'tanggal_disetujui' => now(),
        ]);

        return redirect()->route('verifikator.pinjaman.index')->with('success', 'Pinjaman berhasil disetujui.');
    }

    public function rejectPinjaman($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        
        $pinjaman->update([
            'status' => 'rejected',
            'tanggal_disetujui' => now(),
        ]);

        return redirect()->route('verifikator.pinjaman.index')->with('success', 'Pinjaman ditolak.');
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
    }
}