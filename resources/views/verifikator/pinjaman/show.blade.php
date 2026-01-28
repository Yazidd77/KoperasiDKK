<x-app-layout title="Detail Verifikasi">

    <div class="max-w-5xl mx-auto">
        {{-- Header & Back Button --}}
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Verifikasi Pengajuan</h1>
            <a href="{{ route('verifikator.pinjaman.index') }}" class="text-gray-500 hover:text-gray-700 font-bold text-sm flex items-center gap-2">
                <i class="ph-bold ph-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- KOLOM KIRI: INFO PEMINJAM & DATA PINJAMAN --}}
            <div class="lg:col-span-2 space-y-6">
                
                {{-- Card 1: Data Anggota --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="ph-fill ph-user-circle text-blue-600 text-xl"></i> Data Pemohon
                    </h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500 text-xs">Nama Lengkap</p>
                            <p class="font-bold text-gray-800">{{ $pinjaman->user->profile->nama_lengkap ?? $pinjaman->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Unit Kerja</p>
                            <p class="font-bold text-gray-800">{{ $pinjaman->user->profile->unit_kerja ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Total Simpanan Saat Ini</p>
                            <p class="font-bold text-green-600">Rp {{ number_format($totalSimpananUser, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs">Pinjaman Aktif Lainnya</p>
                            <p class="font-bold {{ $pinjamanAktifLain > 0 ? 'text-red-600' : 'text-gray-800' }}">
                                {{ $pinjamanAktifLain }} Pinjaman
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Detail Pengajuan (ADA TOMBOL DOWNLOAD DISINI) --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="ph-fill ph-file-text text-red-600 text-xl"></i> Rincian Pengajuan
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500 text-sm">Nominal Pengajuan</span>
                            <span class="font-bold text-xl text-gray-900">Rp {{ number_format($pinjaman->jumlah_pengajuan, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500 text-sm">Tenor (Durasi)</span>
                            <span class="font-bold text-gray-900">{{ $pinjaman->durasi_bulan }} Bulan</span>
                        </div>
                        <div class="py-2">
                            <span class="text-gray-500 text-sm block mb-1">Keperluan / Alasan</span>
                            <p class="bg-gray-50 p-3 rounded-lg text-gray-700 text-sm italic">
                                "{{ $pinjaman->alasan }}"
                            </p>
                        </div>

                        {{-- BAGIAN DOKUMEN PENDUKUNG (NEW) --}}
                        <div class="mt-4">
                            <span class="text-gray-500 text-sm block mb-2">Dokumen Pendukung</span>
                            
                            @if($pinjaman->dokumen_pendukung)
                                <div class="flex items-center gap-3 bg-red-50 border border-red-100 p-4 rounded-xl">
                                    <div class="bg-white p-2 rounded-lg shadow-sm text-red-600">
                                        <i class="ph-fill ph-file-pdf text-2xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-900">Berkas_Persyaratan.pdf</p>
                                        <p class="text-xs text-gray-500">Klik tombol di kanan untuk melihat</p>
                                    </div>
                                    <a href="{{ asset('storage/' . $pinjaman->dokumen_pendukung) }}" target="_blank" 
                                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition shadow flex items-center gap-2">
                                        <i class="ph-bold ph-eye"></i> Lihat File
                                    </a>
                                </div>
                            @else
                                <div class="bg-gray-100 p-4 rounded-xl text-center text-gray-400 text-sm italic border border-dashed border-gray-300">
                                    Tidak ada dokumen yang diupload.
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN: PANEL AKSI (TERIMA/TOLAK) --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-6">
                    <h3 class="font-bold text-gray-900 mb-4">Keputusan Verifikator</h3>
                    
                    @if($pinjaman->status == 'pending')
                        <div class="space-y-4">
                            <div class="bg-yellow-50 text-yellow-800 text-xs p-3 rounded-lg border border-yellow-100 mb-4">
                                <i class="ph-fill ph-warning-circle"></i> 
                                Pastikan dokumen valid dan simpanan anggota mencukupi sebelum menyetujui.
                            </div>

                            {{-- Form Setuju --}}
                            <form action="{{ route('verifikator.pinjaman.approve', $pinjaman->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Yakin ingin menyetujui pinjaman ini?')" 
                                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-green-600/20 flex items-center justify-center gap-2">
                                    <i class="ph-bold ph-check-circle"></i> Setujui Pinjaman
                                </button>
                            </form>

                            <div class="relative flex py-2 items-center">
                                <div class="flex-grow border-t border-gray-200"></div>
                                <span class="flex-shrink-0 mx-4 text-gray-400 text-xs uppercase">Atau</span>
                                <div class="flex-grow border-t border-gray-200"></div>
                            </div>

                            {{-- Form Tolak --}}
                            <form action="{{ route('verifikator.pinjaman.reject', $pinjaman->id) }}" method="POST">
                                @csrf
                                <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Penolakan</label>
                                <textarea name="alasan" required rows="2" placeholder="Contoh: Dokumen kurang lengkap..."
                                          class="w-full rounded-lg border-gray-300 text-sm mb-2 focus:ring-red-600 focus:border-red-600"></textarea>
                                
                                <button type="submit" onclick="return confirm('Yakin menolak pengajuan ini?')"
                                        class="w-full bg-white border-2 border-red-100 text-red-600 hover:bg-red-50 font-bold py-2 rounded-xl transition flex items-center justify-center gap-2">
                                    <i class="ph-bold ph-x-circle"></i> Tolak Pengajuan
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- Jika Status Bukan Pending (Sudah diproses) --}}
                        <div class="text-center py-8">
                            @if($pinjaman->status == 'approved')
                                <div class="h-16 w-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="ph-fill ph-check text-3xl"></i>
                                </div>
                                <h4 class="font-bold text-gray-900">Telah Disetujui</h4>
                                <p class="text-xs text-gray-500 mt-1">Pada {{ $pinjaman->updated_at->format('d M Y H:i') }}</p>
                            @elseif($pinjaman->status == 'rejected')
                                <div class="h-16 w-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="ph-fill ph-x text-3xl"></i>
                                </div>
                                <h4 class="font-bold text-gray-900">Telah Ditolak</h4>
                                <p class="text-xs text-gray-500 mt-1">Alasan: {{ $pinjaman->alasan_penolakan }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</x-app-layout>