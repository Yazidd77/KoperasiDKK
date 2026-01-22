<x-app-layout title="Dashboard Admin">
    
    {{-- HEADER SAMBUTAN --}}
    <div class="bg-red-50 border-l-4 border-red-700 p-6 rounded-r-xl shadow-sm mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Dashboard Administrator</h1>
            <p class="text-gray-600 mt-1 flex items-center gap-2 text-sm font-medium">
                <i class="ph-fill ph-calendar-blank text-red-600"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
        {{-- Ikon Hiasan Kanan --}}
        <div class="hidden md:block">
            <i class="ph-duotone ph-shield-check text-6xl text-red-200"></i>
        </div>
    </div>

    {{-- DULU DI SINI ADA KARTU TOTAL ANGGOTA & ASET (SUDAH DIHAPUS) --}}

    {{-- TABEL REGISTRASI TERAKHIR --}}
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <i class="ph-duotone ph-user-plus text-red-600 text-xl"></i>
                5 Registrasi Terakhir
            </h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-red-600 hover:text-red-800 hover:underline">
                Lihat Semua
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Waktu Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentUsers as $user)
                        <tr class="hover:bg-red-50/30 transition-colors duration-200">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $user->profile->nama_lengkap ?? 'Belum Setup Profile' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-4">
                                @if($user->role == 'admin')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                        <i class="ph-bold ph-shield"></i> Admin
                                    </span>
                                @elseif($user->role == 'verifikator')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                                        <i class="ph-bold ph-stamp"></i> Verifikator
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                        <i class="ph-bold ph-user"></i> Anggota
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                <div class="flex flex-col">
                                    <span class="font-bold">{{ $user->created_at->diffForHumans() }}</span>
                                    <span class="text-gray-400">{{ $user->created_at->format('d M Y H:i') }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">
                                Belum ada data pengguna baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>