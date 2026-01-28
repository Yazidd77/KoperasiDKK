<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Antrean Verifikasi']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Antrean Verifikasi']); ?>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Antrean Verifikasi</h1>
            <p class="text-sm text-gray-500">Daftar pengajuan yang menunggu persetujuan Anda.</p>
        </div>
        
        <a href="<?php echo e(route('verifikator.dashboard')); ?>" class="text-sm font-bold text-gray-500 hover:text-red-700 flex items-center gap-2 transition-colors">
            <i class="ph-bold ph-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-900 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tanggal Pengajuan</th>
                        <th class="px-6 py-4">Anggota</th> 
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Tenor</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $pinjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                <?php echo e($item->created_at->format('d M Y')); ?>

                                <span class="block text-xs text-gray-400 font-normal"><?php echo e($item->created_at->format('H:i')); ?> WIB</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900"><?php echo e($item->user->profile->nama_lengkap ?? 'User Tidak Dikenal'); ?></div>
                                <div class="text-xs text-gray-500"><?php echo e($item->user->profile->unit_kerja ?? '-'); ?></div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                Rp <?php echo e(number_format($item->jumlah_pengajuan, 0, ',', '.')); ?>

                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded font-bold text-xs">
                                    <?php echo e($item->durasi_bulan); ?> Bulan
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('verifikator.pinjaman.show', $item->id)); ?>" 
                                   class="inline-flex items-center gap-2 bg-red-700 text-white px-4 py-2 rounded-lg font-bold text-xs hover:bg-red-800 transition-transform active:scale-95 shadow-md shadow-red-700/20">
                                    <i class="ph-bold ph-magnifying-glass"></i> Review
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                Tidak ada antrean verifikasi.
                            </td>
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/verifikator/pinjaman/index.blade.php ENDPATH**/ ?>