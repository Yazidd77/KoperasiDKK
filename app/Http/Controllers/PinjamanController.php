<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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

    public function create()
    {
       $userId = Auth::id();

       // CEK 1: APAKAH ADA PENGAJUAN YANG MASIH GANTUNG (PENDING)?
       $cekPending = Pinjaman::where('user_id', $userId)
                             ->where('status', 'pending')
                             ->exists();

       if ($cekPending) {
           return redirect()->route('pinjaman.index')
               ->with('error', 'Mohon maaf, Anda tidak dapat mengajukan pinjaman baru karena masih ada pengajuan sebelumnya yang berstatus "Menunggu". Harap tunggu konfirmasi Verifikator.');
       }

       // CEK 2: APAKAH PUNYA SIMPANAN?
       $hasSimpanan = Simpanan::where('user_id', $userId)->exists();

       if (!$hasSimpanan) {
           return redirect()->route('pinjaman.index')
               ->with('error', 'Maaf, Anda belum bisa mengajukan pinjaman karena belum memiliki riwayat Simpanan. Silakan hubungi Bendahara.');
       }

       return view('user.pinjaman_create');
    }

    public function store(Request $request)
    {
       // 1. Validasi Input
        $request->validate([
            'jumlah'            => 'required|numeric|min:500000',
            'durasi_bulan'      => 'required|numeric',
            'alasan'            => 'required|string',
            'dokumen_pendukung' => 'required|mimes:pdf|max:5120', 
        ]);

        // 2. Proses Upload File PDF
        $pathDokumen = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $pathDokumen = $request->file('dokumen_pendukung')->store('dokumen_pinjaman', 'public');
        }

        // 3. Simpan ke Database
        Pinjaman::create([
            'user_id'           => Auth::id(),
            'jumlah_pengajuan'  => $request->jumlah, 
            'durasi_bulan'      => $request->durasi_bulan,
            'alasan'            => $request->alasan,
            'dokumen_pendukung' => $pathDokumen,
            'status'            => 'pending',
            'tanggal_pengajuan' => now(),            
            'sisa_tagihan'      => $request->jumlah, 
        ]);

        return redirect()->route('pinjaman.index')->with('success', 'Pengajuan berhasil dikirim!');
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

    // === INI FUNGSI YANG TADI EROR (SEKARANG SUDAH ADA) ===
    public function riwayatAngsuran($id)
    {
        // Ambil data pinjaman beserta cicilannya
        $pinjaman = Pinjaman::with(['cicilans' => function($query) {
            $query->orderBy('angsuran_ke', 'asc'); // Urutkan dari bulan 1, 2, 3...
        }])->where('user_id', Auth::id())->findOrFail($id);

        // Pastikan nama file view ini sesuai dengan yang kamu buat di folder resources/views
        return view('user.pinjaman.riwayat_angsuran', compact('pinjaman'));
    }
}