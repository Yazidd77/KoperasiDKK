<x-app-layout title="Pengaturan Profil">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- FORM WRAPPER: Membungkus Kiri & Kanan agar dikirim sebagai satu kesatuan --}}
            <form action="{{ route('verifikator.settings.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-8">
                @csrf
                @method('PUT')

                {{-- BAGIAN KIRI: KARTU FOTO PROFIL --}}
                <div class="w-full md:w-1/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 text-center border border-gray-100 relative">
                        
                        {{-- AREA FOTO (Bisa diklik) --}}
                        <div class="mb-6 relative group cursor-pointer w-40 h-40 mx-auto" onclick="document.getElementById('fileInput').click()">
                            
                            {{-- LOGIKA 1: Tampilkan Foto Database jika ada --}}
                            @if($user->profile->foto)
                                <img id="previewImage" src="{{ asset('storage/fotos/' . $user->profile->foto) }}" 
                                     class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-xl group-hover:opacity-75 transition-opacity">
                            
                            {{-- LOGIKA 2: Jika tidak ada foto, tampilkan inisial (Default) --}}
                            @else
                                <div id="initialAvatar" class="w-40 h-40 bg-red-100 rounded-full flex items-center justify-center text-5xl font-bold text-red-600 border-4 border-white shadow-xl group-hover:opacity-75 transition-opacity">
                                    {{ substr($user->profile->nama_lengkap ?? $user->email, 0, 1) }}
                                </div>
                                {{-- Elemen IMG kosong tersembunyi (Disiapkan untuk preview nanti) --}}
                                <img id="previewImage" class="hidden w-40 h-40 rounded-full object-cover border-4 border-white shadow-xl">
                            @endif

                            {{-- Overlay Icon Kamera (Muncul saat Hover) --}}
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <div class="bg-black/50 p-2 rounded-full text-white">
                                    <i class="ph-bold ph-camera text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        {{-- INPUT FILE RAHASIA (Disembunyikan) --}}
                        <input type="file" id="fileInput" name="foto" class="hidden" accept="image/*" onchange="previewFile()">

                        {{-- Tombol Teks Bantuan --}}
                        <button type="button" onclick="document.getElementById('fileInput').click()" 
                                class="text-sm text-red-600 font-bold hover:underline mb-4">
                            Ubah Foto Profil
                        </button>
                        
                        <h2 class="text-xl font-extrabold text-gray-900">{{ $user->profile->nama_lengkap ?? 'Nama Belum Diisi' }}</h2>
                        <p class="text-sm text-gray-500 font-medium mb-6 uppercase tracking-wider">Bendahara / Verifikator</p>

                        <div class="text-left space-y-4 border-t border-gray-100 pt-6">
                            <div class="flex justify-between items-center group">
                                <span class="text-gray-400 text-xs font-bold uppercase tracking-wide">NIK</span>
                                <span class="text-gray-700 text-sm font-semibold">{{ $user->profile->nik ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center group">
                                <span class="text-gray-400 text-xs font-bold uppercase tracking-wide">Email</span>
                                <span class="text-gray-700 text-sm font-semibold truncate max-w-[150px]">{{ $user->email }}</span>
                            </div>
                            <div class="flex justify-between items-center group">
                                <span class="text-gray-400 text-xs font-bold uppercase tracking-wide">Status</span>
                                <span class="px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-full border border-green-100">AKTIF</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN KANAN: FORM EDIT BIODATA --}}
                <div class="w-full md:w-2/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-gray-100 h-full">
                        <div class="flex items-center mb-8 pb-4 border-b border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center text-red-600 mr-4">
                                <i class="ph-bold ph-pencil-simple text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Edit Biodata</h3>
                                <p class="text-sm text-gray-500">Perbarui foto dan informasi kontak Anda.</p>
                            </div>
                        </div>

                        {{-- Pesan Sukses --}}
                        @if (session('success'))
                            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                                <i class="ph-fill ph-check-circle text-xl"></i>
                                <span class="font-medium text-sm">{{ session('success') }}</span>
                            </div>
                        @endif

                        <div class="space-y-6">
                            {{-- Input No HP --}}
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP (WhatsApp)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ph-fill ph-whatsapp-logo text-green-500 text-lg"></i>
                                    </div>
                                    <input type="number" name="no_hp" value="{{ old('no_hp', $user->profile->no_hp) }}" 
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all font-medium text-gray-800" required>
                                </div>
                                @error('no_hp')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Input Alamat --}}
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Domisili</label>
                                <div class="relative">
                                    <div class="absolute top-3 left-3 pointer-events-none">
                                        <i class="ph-fill ph-map-pin text-gray-400 text-lg"></i>
                                    </div>
                                    <textarea name="alamat" rows="4" 
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all font-medium text-gray-800 resize-none" required>{{ old('alamat', $user->profile->alamat) }}</textarea>
                                </div>
                                @error('alamat')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Tombol Simpan --}}
                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-red-200 transition-all duration-200 transform hover:-translate-y-1 flex items-center gap-2">
                                <i class="ph-bold ph-floppy-disk"></i>
                                SIMPAN PERUBAHAN
                            </button>
                        </div>
                    </div>
                </div>

            </form> {{-- END FORM --}}

        </div>
    </div>

    {{-- SCRIPT: Menangani Preview Gambar saat file dipilih --}}
    <script>
        function previewFile() {
            const preview = document.getElementById('previewImage'); // Tag IMG
            const initial = document.getElementById('initialAvatar'); // Tag Inisial Huruf
            const file = document.getElementById('fileInput').files[0];
            const reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
                
                // Tampilkan gambar, sembunyikan inisial
                preview.classList.remove('hidden');
                if(initial) initial.classList.add('hidden');
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>