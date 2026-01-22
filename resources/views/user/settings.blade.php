<x-app-layout title="Pengaturan Profil">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- FORM WRAPPER --}}
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-8">
                @csrf
                @method('PUT')

                {{-- BAGIAN KIRI: KARTU FOTO --}}
                <div class="w-full md:w-1/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 text-center border border-gray-100 relative">
                        
                        {{-- Klik foto untuk ganti --}}
                        <div class="mb-6 relative group cursor-pointer w-40 h-40 mx-auto" onclick="document.getElementById('fileInput').click()">
                            
                            @if(Auth::user()->profile->foto)
                                <img id="previewImage" src="{{ asset('storage/fotos/' . Auth::user()->profile->foto) }}" 
                                     class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-xl group-hover:opacity-75 transition-opacity">
                            @else
                                <div id="initialAvatar" class="w-40 h-40 bg-blue-100 rounded-full flex items-center justify-center text-5xl font-bold text-blue-600 border-4 border-white shadow-xl group-hover:opacity-75 transition-opacity">
                                    {{ substr(Auth::user()->profile->nama_lengkap ?? Auth::user()->email, 0, 1) }}
                                </div>
                                <img id="previewImage" class="hidden w-40 h-40 rounded-full object-cover border-4 border-white shadow-xl">
                            @endif

                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <div class="bg-black/50 p-2 rounded-full text-white">
                                    <i class="ph-bold ph-camera text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <input type="file" id="fileInput" name="foto" class="hidden" accept="image/*" onchange="previewFile()">

                        <button type="button" onclick="document.getElementById('fileInput').click()" 
                                class="text-sm text-blue-600 font-bold hover:underline mb-4">
                            Ubah Foto Profil
                        </button>
                        
                        <h2 class="text-xl font-extrabold text-gray-900">{{ Auth::user()->profile->nama_lengkap }}</h2>
                        <p class="text-sm text-gray-500 font-medium mb-6 uppercase tracking-wider">Anggota Koperasi</p>
                    </div>
                </div>

                {{-- BAGIAN KANAN: FORM DATA DIRI --}}
                <div class="w-full md:w-2/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-gray-100 h-full">
                        <div class="flex items-center mb-8 pb-4 border-b border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 mr-4">
                                <i class="ph-bold ph-user-gear text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Edit Data Anggota</h3>
                                <p class="text-sm text-gray-500">Perbarui data diri Anda.</p>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                                <i class="ph-fill ph-check-circle text-xl"></i>
                                <span class="font-medium text-sm">{{ session('success') }}</span>
                            </div>
                        @endif

                        <div class="space-y-6">
                            {{-- Nama Lengkap (Khusus Anggota biasanya boleh ganti nama) --}}
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', Auth::user()->profile->nama_lengkap) }}" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium text-gray-800" required>
                            </div>

                            {{-- No HP --}}
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP (WhatsApp)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ph-fill ph-whatsapp-logo text-green-500 text-lg"></i>
                                    </div>
                                    <input type="number" name="no_hp" value="{{ old('no_hp', Auth::user()->profile->no_hp) }}" 
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium text-gray-800" required>
                                </div>
                            </div>

                            {{-- Alamat --}}
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                                <textarea name="alamat" rows="3" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium text-gray-800 resize-none" required>{{ old('alamat', Auth::user()->profile->alamat) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center gap-2">
                                <i class="ph-bold ph-floppy-disk"></i>
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- SCRIPT PREVIEW --}}
    <script>
        function previewFile() {
            const preview = document.getElementById('previewImage');
            const initial = document.getElementById('initialAvatar');
            const file = document.getElementById('fileInput').files[0];
            const reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
                preview.classList.remove('hidden');
                if(initial) initial.classList.add('hidden');
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>