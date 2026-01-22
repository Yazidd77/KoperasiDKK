<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pinjaman;
<<<<<<< HEAD
use App\Models\Simpanan; // <--- PENTING: Import Model Simpanan
=======
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900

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
        $request->validate([
            'jumlah_pengajuan' => 'required|numeric|min:500000|max:10000000',
            'durasi_bulan'     => 'required|numeric|min:1|max:36',
            'alasan'           => 'required|string|max:36',
        ]);
// 2. LOGIKA PERHITUNGAN BUNGA (1% Flat per Bulan)
        $pokok = $request->jumlah_pengajuan;
        $bungaPersen = 0.01; // 1%
        $durasi = $request->durasi_bulan;

<<<<<<< HEAD
        // Rumus: Bunga = Pokok x 1% x Durasi
        $totalBunga = $pokok * $bungaPersen * $durasi;
        
        // Total Hutang = Pokok + Total Bunga
        $totalTagihan = $pokok + $totalBunga;

        // 3. Simpan ke database
=======
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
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

    public function downloadBukti($id)
    {
        $pinjaman = Pinjaman::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($pinjaman->status != 'approved') {
            return back()->withErrors(['msg' => 'Bukti hanya tersedia untuk pinjaman yang disetujui.']);
        }

        $hash = base64_encode($pinjaman->id . '-' . 'koperasi-secure'); 
        $urlTujuan = route('verifikasi.pinjaman', ['hash' => $hash]);

        $qrcode = base64_encode(QrCode::format('svg')->size(150)->errorCorrection('H')->generate($urlTujuan));

        $pdf = Pdf::loadView('pdf.bukti_pencairan', compact('pinjaman', 'qrcode'));
        
        return $pdf->download('Bukti-Pencairan-Pinjaman-DKK.pdf');
    }

    public function verifikasiQr($hash)
    {
        try {
            $decoded = base64_decode($hash);
            $parts = explode('-', $decoded);
            $id = $parts[0];

            $pinjaman = Pinjaman::with('user.profile')->findOrFail($id);

            return view('general.verifikasi_pinjaman', compact('pinjaman'));

        } catch (\Exception $e) {
            abort(404, 'Data tidak ditemukan atau QR Code tidak valid.');
        }
    }
}