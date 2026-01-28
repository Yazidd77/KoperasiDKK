<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Berubah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-lg max-w-md text-center">
        <div class="mb-4 text-yellow-500 text-5xl flex justify-center">
            ⚠️
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Akun Berubah</h1>
        <p class="text-gray-600 mb-6">
            Kami mendeteksi Anda telah login menggunakan akun berbeda di tab lain.
            <br>
            Untuk keamanan data, tab ini dinonaktifkan.
        </p>
        
        <div class="space-y-3">
            <a href="<?php echo e(url('/')); ?>" class="block w-full py-2 px-4 bg-red-700 text-white rounded-lg hover:bg-red-800 transition">
                Kembali ke Halaman Utama
            </a>
            <p class="text-xs text-gray-400">
                (Tab sebelah Anda masih tetap aktif)
            </p>
        </div>
    </div>
</body>
</html><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/account_changed.blade.php ENDPATH**/ ?>