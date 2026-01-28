<x-app-layout title="Bayar Angsuran">

    <div class="max-w-2xl mx-auto" x-data="{ selectedMethod: null }">
        
        {{-- Header & Tombol Kembali --}}
        <div class="mb-6">
            <a href="{{ route('pinjaman.index') }}" class="text-sm font-bold text-gray-500 hover:text-red-700 flex items-center gap-2 mb-2 transition">
                <i class="ph-bold ph-arrow-left"></i> Kembali ke Daftar
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Form Pembayaran</h1>
            <p class="text-gray-500 text-sm">Pilih metode pembayaran dan transfer sesuai tagihan.</p>
        </div>

        <div class="grid gap-6">
            
            {{-- ================================================= --}}
            {{-- BAGIAN 1: PILIH METODE PEMBAYARAN (DYNAMIC GRID) --}}
            {{-- ================================================= --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3">1. Pilih Metode Pembayaran</label>
                
                {{-- Grid Pilihan --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($paymentMethods as $method)
                        {{-- PERBAIKAN PENTING DI SINI: Gunakan kutip satu (') untuk pembungkus @click dan gunakan @json --}}
                        <div @click='selectedMethod = @json($method)'
                             :class="selectedMethod && selectedMethod.id == {{ $method->id }} ? 'ring-2 ring-red-600 bg-red-50 border-red-600' : 'border-gray-200 hover:border-red-300 hover:shadow-md'"
                             class="cursor-pointer bg-white border rounded-xl p-4 flex flex-col items-center justify-center transition-all duration-200 h-28 group relative overflow-hidden">
                            
                            {{-- Logo Bank --}}
                            <img src="{{ asset($method->logo) }}" 
                                 alt="{{ $method->nama_bank }}" 
                                 class="h-10 object-contain mb-2 group-hover:scale-110 transition-transform">
                            
                            <span class="text-xs font-bold text-gray-600 text-center">{{ $method->nama_bank }}</span>
                            
                            {{-- Icon Check (Muncul saat dipilih) --}}
                            <div x-show="selectedMethod && selectedMethod.id == {{ $method->id }}" 
                                 class="absolute top-2 right-2 text-red-600">
                                <i class="ph-fill ph-check-circle"></i>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Detail Rekening (Muncul Setelah Klik) --}}
                <div x-show="selectedMethod" x-transition.opacity.duration.300ms x-cloak 
                     class="mt-4 p-5 bg-blue-50 border border-blue-100 rounded-xl relative shadow-sm">
                    
                    {{-- SKENARIO A: JIKA TIPE BANK / E-WALLET --}}
                    <template x-if="selectedMethod && selectedMethod.jenis !== 'qris'">
                        <div>
                            <p class="text-xs font-bold text-blue-800 uppercase tracking-wide mb-1">Transfer ke:</p>
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <p class="text-2xl font-extrabold text-gray-900 tracking-tight font-mono" x-text="selectedMethod?.nomor_rekening"></p>
                                    <p class="text-sm text-gray-600">a.n <span x-text="selectedMethod?.atas_nama" class="font-semibold"></span></p>
                                </div>
                                
                                {{-- Tombol Copy --}}
                                <button type="button" 
                                        @click="navigator.clipboard.writeText(selectedMethod.nomor_rekening); alert('Nomor Rekening Disalin!')"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-white border border-blue-200 text-blue-700 font-bold rounded-lg hover:bg-blue-600 hover:text-white transition-colors shadow-sm text-sm">
                                    <i class="ph-bold ph-copy text-lg"></i> SALIN
                                </button>
                            </div>
                            {{-- Pesan Tambahan --}}
                            <div class="mt-3 pt-3 border-t border-blue-100 text-xs text-blue-600 flex gap-1">
                                <i class="ph-fill ph-info"></i> Pastikan nominal transfer sesuai hingga 3 digit terakhir.
                            </div>
                        </div>
                    </template>

                    {{-- SKENARIO B: JIKA TIPE QRIS --}}
                    <template x-if="selectedMethod && selectedMethod.jenis === 'qris'">
                        <div class="flex flex-col items-center justify-center text-center">
                            <p class="text-sm font-bold text-gray-700 mb-3">Scan QR Code di bawah ini:</p>
                            <div class="inline-block bg-white p-2 rounded-lg border shadow-sm mb-2">
                                {{-- Trik menampilkan gambar dynamic di Alpine --}}
                                <img :src="'/' + selectedMethod?.logo" class="w-48 h-48 object-contain">
                            </div>
                            <p class="text-xs text-gray-500">Merchant: <span x-text="selectedMethod?.atas_nama" class="font-bold"></span></p>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- BAGIAN 2: FORM INPUT NOMINAL & UPLOAD            --}}
            {{-- ================================================= --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-2">
                
                {{-- Info Sisa Tagihan --}}
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <span class="text-gray-600 font-bold text-sm">Total Sisa Tagihan</span>
                    <span class="text-xl font-extrabold text-red-600">Rp {{ number_format($pinjaman->sisa_tagihan, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('pembayaran.store', $pinjaman->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf

                    {{-- INPUT HIDDEN ID METODE PEMBAYARAN (WAJIB ADA) --}}
                    {{-- Ini mengambil ID dari kotak yang dipilih user di atas --}}
                    <input type="hidden" name="payment_method_id" :value="selectedMethod ? selectedMethod.id : ''">

                    {{-- Input Nominal --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">2. Nominal yang Dibayar</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">Rp</span>
                            <input type="number" name="jumlah_bayar" required
                                   min="10000" max="{{ $pinjaman->sisa_tagihan }}"
                                   value="{{ $pinjaman->sisa_tagihan }}" 
                                   placeholder="Contoh: 500000"
                                   class="w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 font-bold text-gray-900 focus:ring-red-600 focus:border-red-600">
                        </div>
                    </div>

                    {{-- Upload Bukti --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">3. Upload Bukti Transfer</label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition bg-gray-50/50">
                            <input type="file" name="bukti_transfer" required accept="image/*"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            
                            <div class="space-y-2">
                                <i class="ph-duotone ph-upload-simple text-3xl text-gray-400"></i>
                                <p class="text-sm font-bold text-gray-600">Klik untuk upload foto bukti</p>
                                <p class="text-xs text-gray-400">Format: JPG, PNG (Maks 2MB)</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Kirim --}}
                    <button type="submit" 
                            :disabled="!selectedMethod"
                            :class="!selectedMethod ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-red-700 hover:bg-red-800 shadow-lg shadow-red-700/20'"
                            class="w-full text-white font-bold py-3 rounded-xl transition flex justify-center items-center gap-2">
                        <i class="ph-bold ph-paper-plane-right"></i> Kirim Pembayaran
                    </button>
                    
                    {{-- Pesan Error jika belum pilih bank --}}
                    <p x-show="!selectedMethod" class="text-center text-xs text-red-500 font-semibold animate-pulse">
                        *Silakan pilih metode pembayaran terlebih dahulu
                    </p>
                </form>
            </div>

        </div>
    </div>

</x-app-layout>