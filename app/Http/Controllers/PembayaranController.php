<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Pinjaman;
use App\Models\Pembayaran;
use App\Models\PaymentMethod;

class PembayaranController extends Controller
{
    // 1. Tampilkan Form Bayar
    public function create(Request $request, $id) // <--- Tambahkan Request $request
    {
        $pinjaman = \App\Models\Pinjaman::findOrFail($id);
        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)->get();

        // 1. TANGKAP DATA DARI URL (Halaman Rincian)
        $totalBayar = $request->input('total_bayar');
        $selectedCicilan = $request->input('selected_cicilan');

        // 2. LOGIKA DEFAULT
        // Jika user datang langsung tanpa memilih bulan (total_bayar kosong),
        // maka tampilkan seluruh sisa tagihan seperti biasa.
        if (!$totalBayar) {
            $totalBayar = $pinjaman->sisa_tagihan;
        }

        // 3. Kirim variabel baru ($totalBayar & $selectedCicilan) ke View
        return view('user.pembayaran.form_baru', compact('pinjaman', 'paymentMethods', 'totalBayar', 'selectedCicilan'));
    }

    // 2. Proses Simpan Pembayaran
    public function store(Request $request, $id)
    {
        // 1. Validasi Input (Termasuk ID Bank)
        $request->validate([
            'jumlah_bayar'      => 'required|numeric|min:10000',
            'bukti_transfer'    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'payment_method_id' => 'required|exists:payment_methods,id', // Wajib pilih bank
        ]);

        $pinjaman = Pinjaman::findOrFail($id);

        // 2. Upload File Bukti
        $path = null;
        if ($request->hasFile('bukti_transfer')) {
            $path = $request->file('bukti_transfer')->store('bukti_pembayaran', 'public');
        }

        // 3. Simpan ke Database
        Pembayaran::create([
            'pinjaman_id'       => $pinjaman->id,
            'user_id'           => Auth::id(),
            'payment_method_id' => $request->payment_method_id, // Simpan Bank Pilihan User
            'jumlah_bayar'      => $request->jumlah_bayar,
            'bukti_transfer'    => $path,
            'status'            => 'pending',
            'tanggal_bayar'     => now(),
        ]);

        return redirect()->route('pinjaman.index')
                         ->with('success', 'Pembayaran berhasil dikirim! Silakan tunggu verifikasi Bendahara.');
    }
}