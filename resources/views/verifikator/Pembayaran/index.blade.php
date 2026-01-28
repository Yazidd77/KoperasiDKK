<x-app-layout title="Verifikasi Pembayaran">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Verifikasi Pembayaran</h1>
        <p class="text-sm text-gray-500">Cek bukti transfer anggota sebelum mengurangi tagihan.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-gray-900 font-bold uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Anggota</th>
                    <th class="px-6 py-4">Nominal Bayar</th>
                    <th class="px-6 py-4">Bukti</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pembayaran as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">{{ $item->pinjaman->user->profile->nama_lengkap }}</div>
                            <div class="text-xs text-gray-500">Sisa Hutang: Rp {{ number_format($item->pinjaman->sisa_tagihan, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 font-bold text-green-600">
                            Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ asset('storage/' . $item->bukti_transfer) }}" target="_blank" class="text-blue-600 hover:underline text-xs flex items-center gap-1">
                                <i class="ph-bold ph-image"></i> Lihat Foto
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-2">
                            {{-- Terima --}}
                            <form action="{{ route('verifikator.pembayaran.approve', $item->id) }}" method="POST" onsubmit="return confirm('Yakin data sudah benar? Saldo hutang akan dipotong.')">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-green-700 shadow-sm">
                                    <i class="ph-bold ph-check"></i> Terima
                                </button>
                            </form>
                            {{-- Tolak --}}
                            <form action="{{ route('verifikator.pembayaran.reject', $item->id) }}" method="POST" onsubmit="return confirm('Tolak pembayaran ini?')">
                                @csrf
                                <button type="submit" class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-200">
                                    <i class="ph-bold ph-x"></i> Tolak
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400 italic">Belum ada pembayaran baru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>