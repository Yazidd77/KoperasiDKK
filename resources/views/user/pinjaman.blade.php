<x-app-layout title="Pinjaman">

<<<<<<< HEAD
    {{-- 1. NOTIFIKASI ERROR --}}
    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
             class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="ph-fill ph-warning-circle text-xl"></i>
            <div>
                <p class="text-sm font-bold">Gagal!</p>
                <p class="text-xs">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- 2. NOTIFIKASI SUKSES --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="ph-fill ph-check-circle text-xl"></i>
            <div>
                <p class="text-sm font-bold">Berhasil!</p>
                <p class="text-xs">{{ session('success') }}</p>
            </div>
        </div>
    @endif

=======
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Pinjaman</h1>
            <p class="text-sm text-gray-500">Daftar pengajuan dan status pinjaman Anda.</p>
        </div>
        
<<<<<<< HEAD
        {{-- TOMBOL AJUKAN --}}
=======
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
        <a href="{{ route('pinjaman.create') }}" 
           class="bg-red-700 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md hover:bg-red-800 transition-transform active:scale-95 flex items-center gap-2">
            <i class="ph-bold ph-plus"></i>
            Ajukan Pinjaman Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-900 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tanggal Pengajuan</th>
                        <th class="px-6 py-4">Keperluan</th>
                        <th class="px-6 py-4">Tenor</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Jumlah Pinjaman</th>
                        <th class="px-6 py-4 text-right">Sisa Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pinjaman as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                {{ $item->tanggal_pengajuan->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->alasan }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->durasi_bulan }} Bulan
                            </td>
                            
                            {{-- KOLOM STATUS (DIPERBARUI) --}}
                            <td class="px-6 py-4 text-center">
                                @if($item->status == 'pending')
                                    <span class="px-2.5 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-bold border border-yellow-200 inline-flex items-center gap-1">
                                        <i class="ph-fill ph-clock"></i> Menunggu
                                    </span>
                                @elseif($item->status == 'approved')
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-xs font-bold border border-green-200 inline-flex items-center gap-1">
                                            <i class="ph-fill ph-check-circle"></i> Disetujui
                                        </span>
                                        <a href="{{ route('pinjaman.download', $item->id) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1">
                                            <i class="ph-bold ph-download-simple"></i> Bukti Pencairan
                                        </a>
                                    </div>
                                @elseif($item->status == 'rejected')
                                    {{-- JIKA DITOLAK: Tampilkan Badge + Tooltip Alasan --}}
                                    <div class="flex flex-col items-center group relative">
                                        <span class="px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold border border-red-200 inline-flex items-center gap-1 cursor-help">
                                            <i class="ph-fill ph-x-circle"></i> Ditolak
                                        </span>
                                        
                                        {{-- Cek apakah ada alasan penolakan di database --}}
                                        @if($item->alasan_penolakan)
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 bg-gray-900 text-white text-[10px] leading-tight rounded-lg p-2 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10 text-center">
                                                "{{ $item->alasan_penolakan }}"
                                                {{-- Panah Kecil --}}
                                                <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                                            </div>
                                            <span class="text-[10px] text-red-400 mt-1 underline decoration-dashed cursor-help">Lihat Alasan</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200 inline-flex items-center gap-1">
                                        <i class="ph-fill ph-seal-check"></i> Lunas
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right font-bold text-gray-900">
                                Rp {{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-red-700">
                                Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                <div class="mb-3 flex justify-center">
                                    <div class="h-12 w-12 bg-gray-50 rounded-full flex items-center justify-center">
                                        <i class="ph-duotone ph-file-dashed text-2xl text-gray-300"></i>
                                    </div>
                                </div>
                                Belum ada riwayat pinjaman. Silakan ajukan baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>