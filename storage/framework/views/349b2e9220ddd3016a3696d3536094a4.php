<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard']); ?>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        
        <div class="md:col-span-3 bg-white rounded-2xl p-6 border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900">
                        Halo, <?php echo e(Auth::user()->profile->nama_lengkap ?? Auth::user()->email); ?>!
                    </h2>
                    <p class="text-gray-500 mt-1 text-sm">
                        Selamat datang di Portal Koperasi Dinas Kesehatan Kota Semarang.
                    </p>
                </div>
                <div class="hidden md:block">
                    <i class="ph-duotone ph-buildings text-6xl text-gray-200"></i>
                </div>
            </div>
            
            
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-red-50 rounded-full blur-2xl opacity-50"></div>
        </div>

        
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 border border-blue-100">
                    <i class="ph-fill ph-wallet text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Total Simpanan</p>
                    <h3 class="text-xl font-extrabold text-gray-900">
                        Rp <?php echo e(number_format($totalSimpanan, 0, ',', '.')); ?>

                    </h3>
                </div>
            </div>
        </div>

        
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 border border-orange-100">
                    <i class="ph-fill ph-money text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Sisa Pinjaman</p>
                    <h3 class="text-xl font-extrabold text-gray-900">
                        Rp <?php echo e(number_format($sisaPinjaman, 0, ',', '.')); ?>

                    </h3>
                </div>
            </div>
        </div>

        
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 border border-purple-100">
                    <i class="ph-fill ph-calendar-check text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Bergabung Sejak</p>
                    <h3 class="text-xl font-bold text-gray-900"><?php echo e(Auth::user()->created_at->format('d M Y')); ?></h3>
                </div>
            </div>
        </div>

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/dashboard.blade.php ENDPATH**/ ?>