<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pinjaman;
use App\Models\Cicilan; // <--- PENTING: Import Model Cicilan
use Carbon\Carbon;      // <--- PENTING: Import Carbon untuk tanggal

class PinjamanController extends Controller
{
    // Menampilkan daftar pinjaman masuk
    public function index()
    {
        // Ambil pinjaman yang statusnya 'pending'
        $pinjaman = Pinjaman::with('user')->where('status', 'pending')->latest()->get();
        return view('verifikator.pinjaman.index', compact('pinjaman'));
    }

    // === INI LOGIKA PENTINGNYA ===
    public function approve($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        // 1. Ubah Status Pinjaman jadi Disetujui
        $pinjaman->status = 'disetujui'; // Atau 'approved' sesuai enum database kamu
        
        // Update Tanggal Disetujui (Opsional, buat rekam jejak)
        $pinjaman->tanggal_disetujui = now(); 
        
        $pinjaman->save();

        // 2. GENERATE TAGIHAN BULANAN (CICILAN)
        // Rumus: Total Pinjaman / Durasi Bulan
        // (Pastikan logika bunga sudah dihitung di total_tagihan sebelumnya)
        // Di sini saya asumsikan sisa_tagihan = pokok pinjaman (tanpa bunga)
        // Kalau ada bunga, hitung dulu total_tagihan = pokok + (pokok * bunga/100)
        
        $pokokPerBulan = $pinjaman->jumlah_pengajuan / $pinjaman->durasi_bulan;
        
        // Tentukan jatuh tempo pertama (Misal: Tanggal 5 bulan depan)
        // Logika: Jika disetujui Jan 27, jatuh tempo pertama = 5 Feb
        $jatuhTempo = Carbon::now()->addMonth()->startOfMonth()->addDays(4); // Tanggal 5

        for ($i = 1; $i <= $pinjaman->durasi_bulan; $i++) {
            Cicilan::create([
                'pinjaman_id'    => $pinjaman->id,
                'angsuran_ke'    => $i,
                'jumlah_tagihan' => $pokokPerBulan, // Nominal per bulan
                'jatuh_tempo'    => $jatuhTempo->copy(), // Copy agar tanggal tidak geser2 di loop
                'status'         => 'belum_bayar'
            ]);

            // Geser bulan jatuh tempo untuk angsuran berikutnya
            // Feb -> Mar -> Apr ...
            $jatuhTempo->addMonth();
        }

        return redirect()->route('verifikator.pinjaman.index')
                         ->with('success', 'Pinjaman disetujui & Jadwal Cicilan berhasil dibuat!');
    }

    public function reject(Request $request, $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->status = 'ditolak';
        $pinjaman->alasan_penolakan = $request->alasan; // Pastikan kolom ini ada di DB
        $pinjaman->save();

        return back()->with('success', 'Pinjaman telah ditolak.');
    }

    // Menampilkan Daftar Cicilan (Ala SPayLater)
    public function riwayatAngsuran($id)
    {
        // Ambil data pinjaman beserta cicilannya
        $pinjaman = Pinjaman::with(['cicilans' => function($query) {
            $query->orderBy('angsuran_ke', 'asc'); // Urutkan dari bulan 1, 2, 3...
        }])->where('user_id', Auth::id())->findOrFail($id);

        return view('user.pinjaman.riwayat_angsuran', compact('pinjaman'));
    }
}