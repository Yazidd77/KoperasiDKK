<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Berubah - Koperasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-md w-full text-center">
        <div class="mb-4 flex justify-center">
            <div class="bg-yellow-100 p-4 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Akun Berubah</h2>
        <p class="text-gray-600 mb-6">
            Kami mendeteksi Anda telah login menggunakan akun berbeda di tab lain.
            <br><br>
            Saat ini Anda aktif sebagai: <br>
            <strong>{{ Auth::user()->name ?? Auth::user()->email }}</strong> ({{ ucfirst(Auth::user()->role) }})
        </p>
        
        <div class="flex flex-col gap-3">
            <a href="{{ route('dashboard') }}" class="w-full py-2 px-4 bg-red-700 hover:bg-red-800 text-white rounded-lg font-bold transition">
                Lanjut ke Dashboard
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-4 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg font-medium transition">
                    Logout / Ganti Akun
                </button>
            </form>
        </div>
    </div>
</body>
</html>