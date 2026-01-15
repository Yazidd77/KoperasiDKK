<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Profile;
use App\Models\User;

class VerifikatorSetupController extends Controller
{
    /**
     * Menampilkan halaman formulir aktivasi (Setup Profile).
     */
    public function index()
    {
        // Cek kolom 'is_setup_completed' di tabel users
        // Jika sudah true (sudah pernah setup), langsung lempar ke dashboard
        if (Auth::user()->is_setup_completed) {
            return redirect()->route('verifikator.dashboard');
        }

        return view('verifikator.setup');
    }

    /**
     * Memproses penyimpanan data profil dan update password baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input dengan Pesan Custom Bahasa Indonesia
        $request->validate([
            'nik'          => 'required|numeric|digits:16|unique:profiles,nik',
            'nama_lengkap' => 'required|string|max:255',
            'no_hp'        => 'required|numeric',
            'password'     => 'required|string|min:8|confirmed',
        ], [
            // --- CUSTOM MESSAGES (BAHASA INDONESIA) ---
            'nik.required'       => 'NIK wajib diisi.',
            'nik.numeric'        => 'NIK harus berupa angka.',
            'nik.digits'         => 'NIK harus 16 digit.',
            'nik.unique'         => 'NIK ini sudah terdaftar.',
            
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            
            'no_hp.required'     => 'Nomor HP wajib diisi.',
            'no_hp.numeric'      => 'Nomor HP harus berupa angka.',
            
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::find(Auth::id());

        // 2. Simpan atau Update Profile
        // Kita gunakan updateOrCreate untuk keamanan.
        Profile::updateOrCreate(
            ['user_id' => $user->id], // Cari berdasarkan ID User
            [
                'nik'          => $request->nik,
                'nama_lengkap' => $request->nama_lengkap,
                'no_hp'        => $request->no_hp,
                // Default value untuk kolom lain
                'alamat'       => '-', 
                'unit_kerja'   => 'Pengurus Koperasi',
            ]
        );

        // 3. Update Password User
        $user->password = Hash::make($request->password);

        // 4. PENTING: Tandai bahwa user ini SUDAH selesai setup
        $user->is_setup_completed = true; 
        
        $user->save();

        // 5. Redirect ke Dashboard
        return redirect()->route('verifikator.dashboard')
            ->with('success', 'Akun berhasil diaktivasi! Profil Anda telah dilengkapi.');
    }
}