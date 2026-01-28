<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Koperasi'); ?> - Koperasi DKK Semarang</title>

    <link rel="shortcut icon" href="<?php echo e(asset('images/logo-dinkes.png')); ?>" type="image/png">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>[x-cloak]{display:none !important}</style>
</head>

<body class="h-full font-sans antialiased text-gray-900" x-data="{ sidebarOpen: false }">

    
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-sm shadow-black/10 transform transition-transform duration-300 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <div class="h-16 flex items-center justify-center bg-red-700 px-4">
            <div class="flex items-center gap-3 text-white">
                <div class="bg-white p-1.5 rounded-xl shadow-md shrink-0">
                    <img src="<?php echo e(asset('images/logo-dinkes.png')); ?>" alt="Logo" class="h-9 w-9 object-contain">
                </div>
                <div class="leading-tight text-left">
                    <span class="block font-extrabold tracking-wide text-base">KOPERASI</span>
                    <span class="block text-[10px] opacity-90 font-semibold tracking-wider">DKK SEMARANG</span>
                </div>
            </div>
        </div>

        <nav class="p-3 space-y-2 overflow-y-auto h-[calc(100vh-4rem)] flex flex-col">
            <div class="flex-1">
                <p class="px-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 mt-2">Menu Utama</p>

                <?php if(Auth::user()->role == 'admin'): ?>
                    
                    <a href="<?php echo e(route('admin.dashboard')); ?>"
                       class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-chart-pie-slice text-lg"></i> Dashboard Admin
                    </a>
                    <a href="<?php echo e(route('admin.users.index')); ?>" 
                       class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('admin.users.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-users text-lg"></i> Kelola Pengguna
                    </a>

                <?php elseif(Auth::user()->role == 'verifikator'): ?>
                    
                    
                    
                    
                    <a href="<?php echo e(route('verifikator.dashboard')); ?>"
                       class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('verifikator.dashboard') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-stamp text-lg"></i> 
                        <span>Dashboard</span>
                    </a>

                    
                    <a href="<?php echo e(route('verifikator.simpanan.create')); ?>" 
                       class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('verifikator.simpanan.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-money text-lg"></i> 
                        <span>Input Simpanan</span>
                    </a>

                    
                    <?php $pendingCount = \App\Models\Pinjaman::where('status', 'pending')->count(); ?>
                    <a href="<?php echo e(route('verifikator.pinjaman.index')); ?>" 
                       class="group flex items-center justify-between px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('verifikator.pinjaman.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <div class="flex items-center gap-3">
                            <i class="ph ph-file-text text-lg"></i> 
                            <span>Ajuan Pinjaman</span>
                        </div>
                        <?php if($pendingCount > 0): ?>
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white shadow-sm group-hover:bg-red-700 group-hover:scale-110 transition-transform">
                                <?php echo e($pendingCount); ?>

                            </span>
                        <?php endif; ?>
                    </a>

                    
                    <?php $pendingBayar = \App\Models\Pembayaran::where('status', 'pending')->count(); ?>
                    <a href="<?php echo e(route('verifikator.pembayaran.verifikasi')); ?>" 
                       class="group flex items-center justify-between px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('verifikator.pembayaran.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <div class="flex items-center gap-3">
                            <i class="ph ph-receipt text-lg"></i> 
                            <span>Cek Pembayaran</span>
                        </div>
                        <?php if($pendingBayar > 0): ?>
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-green-600 text-[10px] font-bold text-white shadow-sm group-hover:bg-green-700 group-hover:scale-110 transition-transform">
                                <?php echo e($pendingBayar); ?>

                            </span>
                        <?php endif; ?>
                    </a>

                    
                    <a href="<?php echo e(route('verifikator.settings.edit')); ?>" 
                       class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('verifikator.settings.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-gear text-lg"></i> 
                        <span>Pengaturan</span>
                    </a>

                <?php else: ?>
                    
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('dashboard') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-squares-four text-lg"></i> Dashboard
                    </a>
                    <a href="<?php echo e(route('simpanan.index')); ?>" class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('simpanan.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-piggy-bank text-lg"></i> Simpanan
                    </a>
                    <a href="<?php echo e(route('pinjaman.index')); ?>" class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('pinjaman.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-hand-coins text-lg"></i> Pinjaman
                    </a>
                    <a href="<?php echo e(route('settings.edit')); ?>" class="flex items-center gap-3 px-3 py-3 text-sm font-medium rounded-lg transition-colors <?php echo e(request()->routeIs('settings.*') ? 'bg-red-50 text-red-700 border-l-4 border-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'); ?>">
                        <i class="ph ph-gear text-lg"></i> Pengaturan
                    </a>
                <?php endif; ?>
            </div>

            
            <div class="pt-4 border-t border-gray-100 mt-auto">
                <form method="POST" action="<?php echo e(route('logout')); ?>" id="logout_form" style="display: none;">
                    <?php echo csrf_field(); ?>
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout_form').submit();" 
                   class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl shadow-sm text-sm font-bold text-white bg-red-700 hover:bg-red-800 transition-transform active:scale-[0.98]">
                    <i class="ph-bold ph-sign-out text-lg"></i> KELUAR
                </a>
            </div>
        </nav>
    </aside>

    
    <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden"></div>

    
    <div class="lg:pl-64 flex flex-col min-h-screen">
        
        
        <header class="h-16 bg-red-700 sticky top-0 z-30 shadow-sm shadow-black/10">
            <div class="h-full px-4 lg:px-8">
                <div class="h-full max-w-6xl mx-auto flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl text-white/90 hover:bg-white/10">
                            <i class="ph ph-list text-2xl"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex items-center gap-3 bg-white/10 border border-white/15 rounded-xl px-3 py-2">
                            <div class="text-right leading-tight">
                                <p class="text-sm font-extrabold text-white">
                                    <?php echo e(Auth::user()->profile->nama_lengkap ?? Auth::user()->email); ?>

                                </p>
                                <p class="text-xs text-white/80 capitalize">
                                    <?php echo e(Auth::user()->role == 'admin' ? 'Administrator' : (Auth::user()->role == 'verifikator' ? 'Bendahara' : 'Anggota')); ?>

                                </p>
                            </div>
                        </div>
                        
                        
                        <?php
                            $settingsRoute = '#';
                            if(Auth::user()->role == 'verifikator') {
                                $settingsRoute = route('verifikator.settings.edit');
                            } else {
                                $settingsRoute = route('settings.edit');
                            }
                        ?>

                        
                        <a href="<?php echo e($settingsRoute); ?>" 
                           class="h-10 w-10 bg-white rounded-full flex items-center justify-center border-2 border-white/40 text-red-700 overflow-hidden relative shadow-sm hover:scale-105 hover:ring-2 hover:ring-white/50 transition-all duration-200 group"
                           title="Pengaturan Profil">
                           
                            <?php if(Auth::user()->profile && Auth::user()->profile->foto): ?>
                                <img src="<?php echo e(asset('storage/fotos/' . Auth::user()->profile->foto)); ?>" 
                                     alt="Profile" 
                                     class="h-full w-full object-cover">
                            <?php else: ?>
                                <span class="font-bold text-lg group-hover:text-red-800 transition-colors">
                                    <?php echo e(substr(Auth::user()->profile->nama_lengkap ?? Auth::user()->email, 0, 1)); ?>

                                </span>
                            <?php endif; ?>
                        </a>

                    </div>
                </div>
            </div>
        </header>

        
        <main id="main-content" class="flex-1 bg-gray-50">
            <div class="p-4 lg:p-8">
                <div class="max-w-6xl mx-auto">
                    
                    
                    <?php if(session('success')): ?>
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition.duration.500ms
                             class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center gap-3 shadow-sm">
                            <i class="ph-fill ph-check-circle text-xl"></i>
                            <span class="font-bold"><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition.duration.500ms
                             class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 shadow-sm">
                            <i class="ph-fill ph-x-circle text-xl"></i>
                            <span class="font-bold"><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition.duration.500ms
                             class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 shadow-sm">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="ph-fill ph-warning-circle text-xl"></i>
                                <span class="font-bold">Periksa Kembali Inputan Anda:</span>
                            </div>
                            <ul class="list-disc list-inside text-sm ml-2">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php echo e($slot); ?>

                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-gray-200">
            <div class="px-4 lg:px-8 py-4">
                <div class="max-w-6xl mx-auto text-center text-xs text-gray-500">
                    &copy; <?php echo e(date('Y')); ?> Dinas Kesehatan Kota Semarang
                </div>
            </div>
        </footer>
    </div>

    
    <script>
        const idleDuration = 15 * 60 * 1000; 
        
        let idleTimer;

        function logoutUser() {
            const logoutForm = document.getElementById('logout_form');
            if (logoutForm) {
                logoutForm.submit(); 
            } else {
                window.location.reload();
            }
        }

        function resetTimer() {
            clearTimeout(idleTimer);
            idleTimer = setTimeout(logoutUser, idleDuration);
        }

        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.onkeypress = resetTimer;
        document.ontouchstart = resetTimer; 
        document.onclick = resetTimer;      
        document.onscroll = resetTimer;     
    </script>

    
    
    <script>
        document.addEventListener('visibilitychange', function() {
            // Hanya jalankan cek jika tab sedang dibuka/aktif
            if (document.visibilityState === 'visible') {
                checkSession();
            }
        });

        function checkSession() {
            // Gunakan timestamp agar browser tidak mengambil data cache lama
            let noCacheUrl = '/check-session-user?t=' + new Date().getTime();

            fetch(noCacheUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'Cache-Control': 'no-cache'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Konversi ke String agar '1' sama dengan 1
                let localUserId = String("<?php echo e(Auth::id()); ?>"); 
                let serverUserId = String(data.user_id);

                console.log(`Cek Sesi: Local=${localUserId}, Server=${serverUserId}`);

                // KONDISI 1: JIKA ID SAMA (Tab ini adalah tab yang benar/aktif)
                if (localUserId === serverUserId) {
                    return; // Aman, tidak perlu ngapa-ngapain
                }

                // KONDISI 2: JIKA ID BEDA (Tab ini adalah tab lama)
                if (localUserId !== serverUserId) {
                    
                    // Jika Server ID null (artinya user logout di tab lain)
                    if (serverUserId === 'null' || serverUserId === '' || serverUserId === 'undefined') {
                        // Redirect ke login karena sesi memang sudah habis
                        window.location.href = "<?php echo e(route('login')); ?>";
                    } 
                    // Jika Server ID ada tapi beda (artinya Ganti Akun di tab sebelah)
                    else {
                        // Redirect ke halaman pemberitahuan "Akun Berubah"
                        // PENTING: Jangan logout, jangan ke login. Cuma pindah ke ruang isolasi.
                        window.location.href = "<?php echo e(route('account.changed')); ?>"; 
                    }
                }
            })
            .catch(error => {
                console.error('Gagal mengecek sesi:', error);
            });
        }
    </script>

</body>
</html><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/components/app-layout.blade.php ENDPATH**/ ?>