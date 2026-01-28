<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Dashboard Admin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Admin']); ?>
    
    
    <div class="bg-white rounded-2xl p-8 mb-8 border border-gray-200 shadow-sm relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Administrator</h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                <i class="ph-fill ph-calendar-blank"></i>
                <?php echo e(\Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y')); ?>

            </p>
        </div>
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-red-50 to-transparent"></div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        
        
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="h-14 w-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-3xl">
                <i class="ph-fill ph-users"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Anggota</p>
                <h3 class="text-3xl font-extrabold text-gray-900 mt-1"><?php echo e($totalAnggota); ?></h3>
            </div>
        </div>

        
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="h-14 w-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-3xl">
                <i class="ph-fill ph-money"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Aset Koperasi</p>
                <h3 class="text-3xl font-extrabold text-gray-900 mt-1">
                    Rp <?php echo e(number_format($totalAset, 0, ',', '.')); ?>

                </h3>
            </div>
        </div>

    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <i class="ph-bold ph-user-plus text-lg"></i>
                5 Registrasi Terakhir
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-900 font-bold uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama Lengkap</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Waktu Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            <?php echo e($u->profile->nama_lengkap ?? 'User Baru'); ?>

                        </td>
                        <td class="px-6 py-4"><?php echo e($u->email); ?></td>
                        <td class="px-6 py-4">
                            <?php if($u->role == 'admin'): ?>
                                <span class="bg-gray-100 text-gray-800 px-2.5 py-1 rounded-md text-xs font-bold border border-gray-200">Admin</span>
                            <?php elseif($u->role == 'verifikator'): ?>
                                <span class="bg-purple-50 text-purple-700 px-2.5 py-1 rounded-md text-xs font-bold border border-purple-200">Verifikator</span>
                            <?php else: ?>
                                <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-xs font-bold border border-blue-200">Anggota</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            <?php echo e($u->created_at->diffForHumans()); ?> 
                            <span class="text-xs text-gray-400 block">
                                <?php echo e($u->created_at->format('d M Y H:i')); ?>

                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada data anggota.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>