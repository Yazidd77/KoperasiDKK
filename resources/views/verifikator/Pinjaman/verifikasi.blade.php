<x-app-layout title="Verifikasi Pinjaman">

    {{-- Header --}}
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Verifikasi Pinjaman</h1>
            <p class="text-sm text-gray-500">Daftar anggota yang menunggu persetujuan pinjaman.</p>
        </div>
        <div class="bg-orange-100 text-orange-700 px-4 py-2 rounded-lg font-bold text-sm flex items-center gap-2">
            <i class="ph-fill ph-clock-countdown text-lg"></i>
            {{ $pengajuanPinjaman->count() }} Menunggu
        </div>
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2 shadow-sm">
            <i class="ph-fill ph-check-circle text-xl"></i>
            <strong>Berhasil:</strong> {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Full --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        @if($pengajuanPinjaman->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <i class="ph-duotone ph-check-circle text-4xl mb-2 text-gray-300"></i>
                <p>Tidak ada pengajuan pinjaman yang perlu diverifikasi saat ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-800 font-bold uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Tgl Pengajuan</th>
                            <th class="px-6 py-4">Anggota</th>
                            <th class="px-6 py-4">Keperluan</th>
                            <th class="px-6 py-4">Nominal Pinjaman</th>
                            <th class="px-6 py-4 text-right">Total Tagihan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pengajuanPinjaman as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            
                            {{-- 1. Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900">
                                    {{ $item->created_at->format('d M Y') }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $item->created_at->format('H:i') }} WIB
                                </div>
                            </td>

                            {{-- 2. Anggota --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">
                                    {{ $item->user->profile?->nama_lengkap ?? 'Tanpa Nama' }}
                                </div>
                                <div class="text-xs text-gray-500 mb-1.5">
                                    NIK: {{ $item->user->profile?->nik ?? '-' }}
                                </div>

                                {{-- INFO TOTAL SIMPANAN --}}
                                <div class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-2 py-1 rounded-md text-xs font-bold border border-emerald-100 shadow-sm" title="Total akumulasi simpanan anggota ini">
                                    <i class="ph-fill ph-piggy-bank text-emerald-600"></i>
                                    <span>
                                        Simpanan: Rp {{ number_format($item->user->simpanan->sum('jumlah'), 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>

                            {{-- 3. Keperluan --}}
                            <td class="px-6 py-4">
                                <p class="italic text-gray-600">"{{ $item->alasan }}"</p>
                            </td>

                            {{-- 4. Detail Pinjaman --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">
                                    Rp {{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}
                                </div>
                                <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded font-bold">
                                    {{ $item->durasi_bulan }} Bulan
                                </span>
                            </td>

                            {{-- 5. Sisa Tagihan --}}
                            <td class="px-6 py-4 text-right">
                                <div class="font-bold text-red-600 text-base">
                                    Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    Termasuk Bunga
                                </div>
                            </td>

                            {{-- 6. Aksi --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    
                                    {{-- Tombol Approve (Langsung Submit) --}}
                                    <form action="{{ route('verifikator.pinjaman.approve', $item->id) }}" method="POST" onsubmit="return confirm('Setujui pinjaman atas nama {{ $item->user->profile?->nama_lengkap }}?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg transition shadow-sm flex items-center gap-1 text-xs font-bold">
                                            <i class="ph-bold ph-check"></i> Terima
                                        </button>
                                    </form>

                                    {{-- Tombol Reject (Membuka Modal dengan Auto Focus) --}}
                                    <div x-data="{ openModal: false }">
                                        
                                        {{-- Trigger Button: Menambahkan $nextTick untuk fokus otomatis --}}
                                        <button @click="openModal = true; $nextTick(() => $refs.inputAlasan.focus())" type="button" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition shadow-sm flex items-center gap-1 text-xs font-bold">
                                            <i class="ph-bold ph-x"></i> Tolak
                                        </button>
                                    
                                        {{-- Modal / Popup --}}
                                        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm" x-cloak>
                                            <div @click.away="openModal = false" class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all text-left">
                                                
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Tolak Pengajuan?</h3>
                                                <p class="text-sm text-gray-500 mb-4">
                                                    Berikan alasan kenapa pengajuan atas nama <strong>{{ $item->user->profile->nama_lengkap }}</strong> ditolak.
                                                </p>
                                    
                                                <form action="{{ route('verifikator.pinjaman.reject', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    
                                                    <div class="mb-4">
                                                        <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                                                        
                                                        {{-- Textarea dengan x-ref untuk target focus --}}
                                                        <textarea 
                                                            x-ref="inputAlasan"
                                                            name="alasan_penolakan" 
                                                            rows="3" 
                                                            required
                                                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm placeholder:italic"
                                                            placeholder="Ketik alasan di sini..."></textarea>
                                                    </div>
                                    
                                                    <div class="flex justify-end gap-3">
                                                        <button @click="openModal = false" type="button" class="px-4 py-2 text-sm font-bold text-gray-600 hover:bg-gray-100 rounded-xl transition">
                                                            Batal
                                                        </button>
                                                        <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-lg shadow-red-200 transition">
                                                            Kirim Penolakan
                                                        </button>
                                                    </div>
                                                </form>
                                    
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-app-layout>