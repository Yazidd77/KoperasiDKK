<x-app-layout title="Aktivasi Akun Bendahara">
    
    {{-- CSS Wajib: Biar autofill browser warnanya putih bersih --}}
    <style>
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: #111827 !important;
        }
    </style>

    <div class="p-4 md:p-8">
        {{-- Header Merah --}}
        <div class="bg-red-700 rounded-2xl p-6 md:p-8 shadow-lg mb-6 relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="text-2xl font-extrabold text-white mb-2">Aktivasi Akun Bendahara</h1>
                <p class="text-white/90 text-sm">Lengkapi biodata dan atur password baru Anda.</p>
            </div>
        </div>

        {{-- Card Putih --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
            <form action="{{ route('verifikator.setup.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    
                    {{-- Nama Lengkap --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                            class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 py-2.5"
                            placeholder="Sesuai KTP">
                    </div>

                    {{-- NIK (Tanpa JS, Validasi lewat PHP nanti) --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">NIK *</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required
                            class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 py-2.5"
                            placeholder="16 digit angka">
                        <p class="text-xs text-gray-400 mt-1">Hanya angka.</p>
                    </div>

                    {{-- No HP (Tanpa JS) --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nomor HP (WhatsApp) *</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                            class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 py-2.5"
                            placeholder="Contoh: 08123456789">
                    </div>

                    {{-- Unit Kerja --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Unit Kerja</label>
                        <input type="text" value="Pengurus Koperasi" readonly
                            class="block w-full rounded-xl border-gray-300 bg-gray-100 text-gray-500 cursor-not-allowed py-2.5">
                    </div>
                </div>

                <hr class="border-gray-100 my-6">

                {{-- Password --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Password Baru *</label>
                        <input type="password" name="password" required
                            class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 py-2.5"
                            placeholder="Min. 8 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ulangi Password *</label>
                        <input type="password" name="password_confirmation" required
                            class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 py-2.5"
                            placeholder="Ketik ulang">
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-4">
                    <button type="submit"
                        class="px-8 py-3 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold shadow-lg transition transform active:scale-95">
                        Simpan & Aktifkan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>