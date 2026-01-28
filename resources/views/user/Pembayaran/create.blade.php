<x-app-layout title="Bayar Angsuran">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Form Pembayaran</h1>
            <p class="text-gray-500 text-sm">Transfer sesuai nominal tagihan.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            {{-- Info Rekening --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6">
                <h3 class="text-blue-900 font-bold mb-2">Rekening Tujuan:</h3>
                <p class="font-mono text-lg font-bold text-gray-800">BRI: 009-112-3344-55</p>
                <p class="text-sm text-gray-500">a.n Koperasi DKK Semarang</p>
            </div>

            <form action="{{ route('pembayaran.store', $pinjaman->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Input Nominal --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nominal Bayar</label>
                    <input type="number" name="jumlah_bayar" required
                           value="{{ $pinjaman->sisa_tagihan }}" max="{{ $pinjaman->sisa_tagihan }}"
                           class="w-full rounded-xl border-gray-300 font-bold text-gray-900 focus:ring-red-600 focus:border-red-600">
                </div>

                {{-- Upload Bukti --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Bukti Transfer</label>
                    <input type="file" name="bukti_transfer" required accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                </div>

                <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 rounded-xl transition">
                    Kirim Pembayaran
                </button>
            </form>
        </div>
    </div>
</x-app-layout>