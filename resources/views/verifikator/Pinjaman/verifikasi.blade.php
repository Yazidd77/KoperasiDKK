<x-app-layout title="Verifikasi Pinjaman">

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Verifikasi Pinjaman</h1>
            <p class="text-sm text-gray-500">Daftar pengajuan pinjaman yang menunggu persetujuan Anda.</p>
        </div>
        
        <div class="bg-orange-50 text-orange-700 px-4 py-2 rounded-lg text-sm font-bold border border-orange-200">
            {{ $pengajuanPinjaman->count() }} Pengajuan Menunggu
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-900 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Anggota</th>
                        <th class="px-6 py-4">Jumlah Pinjaman</th>
                        <th class="px-6 py-4">Tenor</th>
                        <th class="px-6 py-4">Total Simpanan</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuanPinjaman as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                {{ $item->created_at->format('d M Y') }}
                                <div class="text-xs text-gray-400 font-normal">{{ $item->created_at->format('H:i') }} WIB</div>
                            </td>
                            
                            {{-- Info Anggota --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $item->user->profile->nama_lengkap ?? $item->user->email }}</div>
                                <div class="text-xs text-gray-500">{{ $item->user->email }}</div>
                            </td>

                            {{-- Jumlah --}}
                            <td class="px-6 py-4 font-bold text-gray-900">
                                Rp {{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}
                                <div class="text-xs text-gray-500 font-normal block mt-1 italic">
                                    "{{ Str::limit($item->alasan, 20) }}"
                                </div>
                            </td>
                            
                            {{-- Tenor --}}
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-bold">
                                    {{ $item->durasi_bulan }} Bulan
                                </span>
                            </td>

                            {{-- Total Simpanan (Untuk Pertimbangan) --}}
                            <td class="px-6 py-4">
                                @php 
                                    $totalSimpanan = $item->user->simpanan->sum('jumlah'); 
                                    $ratio = ($totalSimpanan > 0) ? ($item->jumlah_pengajuan / $totalSimpanan) : 0;
                                @endphp
                                
                                <div class="text-xs">
                                    Rp {{ number_format($totalSimpanan, 0, ',', '.') }}
                                </div>

                                {{-- Indikator Keamanan (Jika pinjaman > 3x lipat simpanan, beri warning) --}}
                                @if($item->jumlah_pengajuan > $totalSimpanan * 3)
                                    <span class="text-[10px] text-red-600 font-bold flex items-center gap-1 mt-1">
                                        <i class="ph-fill ph-warning"></i> High Risk
                                    </span>
                                @else
                                    <span class="text-[10px] text-green-600 font-bold flex items-center gap-1 mt-1">
                                        <i class="ph-fill ph-check"></i> Aman
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2" x-data="{ modalOpen: false }">
                                    
                                    {{-- 1. TOMBOL SETUJUI --}}
                                    <form action="{{ route('verifikator.pinjaman.approve', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menyetujui pinjaman ini?')">
                                        @csrf
                                        <button type="submit" class="bg-green-100 text-green-700 p-2 rounded-lg hover:bg-green-600 hover:text-white transition-all shadow-sm" title="Setujui">
                                            <i class="ph-bold ph-check text-lg"></i>
                                        </button>
                                    </form>

                                    {{-- 2. TOMBOL TOLAK (Buka Modal) --}}
                                    <button @click="modalOpen = true" class="bg-red-100 text-red-700 p-2 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Tolak">
                                        <i class="ph-bold ph-x text-lg"></i>
                                    </button>

                                    {{-- === MODAL ALASAN PENOLAKAN (AlpineJS) === --}}
                                    <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm" style="display: none;">
                                        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all" @click.away="modalOpen = false">
                                            
                                            <h3 class="text-lg font-bold text-gray-900 mb-2 text-left">Tolak Pinjaman</h3>
                                            <p class="text-sm text-gray-500 mb-4 text-left">
                                                Masukkan alasan penolakan untuk memberi tahu anggota.
                                            </p>

                                            <form action="{{ route('verifikator.pinjaman.reject', $item->id) }}" method="POST">
                                                @csrf
                                                <textarea name="alasan" rows="3" required placeholder="Contoh: Saldo simpanan belum mencukupi..." 
                                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm mb-4"></textarea>
                                                
                                                <div class="flex justify-end gap-3">
                                                    <button type="button" @click="modalOpen = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-xl text-sm font-bold hover:bg-gray-200">
                                                        Batal
                                                    </button>
                                                    <button type="submit" class="px-4 py-2 text-white bg-red-600 rounded-xl text-sm font-bold hover:bg-red-700">
                                                        Tolak Pengajuan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- End Modal --}}

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                <div class="mb-3 flex justify-center">
                                    <div class="h-12 w-12 bg-gray-50 rounded-full flex items-center justify-center border border-gray-100">
                                        <i class="ph-duotone ph-check-circle text-2xl text-green-500"></i>
                                    </div>
                                </div>
                                <p>Tidak ada pengajuan pinjaman baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>