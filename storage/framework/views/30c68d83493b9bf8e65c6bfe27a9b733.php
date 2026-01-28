<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Pinjaman']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pinjaman']); ?>

    
    <?php if(session('error')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
             class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm transition-all duration-500">
            <i class="ph-fill ph-warning-circle text-xl shrink-0"></i>
            <div>
                <p class="text-sm font-bold">Gagal!</p>
                <p class="text-xs"><?php echo e(session('error')); ?></p>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if(session('success')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm transition-all duration-500">
            <i class="ph-fill ph-check-circle text-xl shrink-0"></i>
            <div>
                <p class="text-sm font-bold">Berhasil!</p>
                <p class="text-xs"><?php echo e(session('success')); ?></p>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="text-center md:text-left">
            <h1 class="text-2xl font-bold text-gray-900">Data Pinjaman</h1>
            <p class="text-sm text-gray-500">Daftar pengajuan dan status pinjaman Anda.</p>
        </div>
        
        <a href="<?php echo e(route('pinjaman.create')); ?>" 
           class="bg-red-700 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md hover:bg-red-800 transition-transform active:scale-95 flex items-center gap-2">
            <i class="ph-bold ph-plus"></i>
            Ajukan Pinjaman Baru
        </a>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-900 font-bold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Keperluan</th>
                        <th class="px-6 py-4">Tenor</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Jumlah</th>
                        <th class="px-6 py-4 text-right">Sisa Tagihan</th>
                        <th class="px-6 py-4 text-center">Aksi</th> 
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $pinjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                <?php echo e($item->created_at->format('d M Y')); ?>

                            </td>
                            
                            
                            <td class="px-6 py-4">
                                <?php echo e($item->keperluan ?? '-'); ?>

                            </td>
                            
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php echo e($item->durasi_bulan); ?> Bulan
                            </td>
                            
                            
                            <td class="px-6 py-4 text-center">
                                <div class="flex flex-col items-center justify-center gap-1">
                                    <?php if($item->status == 'pending'): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-bold border border-yellow-200 inline-flex items-center gap-1">
                                            <i class="ph-fill ph-clock"></i> Menunggu
                                        </span>
                                    <?php elseif($item->status == 'approved'): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-xs font-bold border border-green-200 inline-flex items-center gap-1">
                                            <i class="ph-fill ph-check-circle"></i> Disetujui
                                        </span>
                                    <?php elseif($item->status == 'rejected'): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold border border-red-200 inline-flex items-center gap-1">
                                            <i class="ph-fill ph-x-circle"></i> Ditolak
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-bold border border-gray-200">
                                            <?php echo e(ucfirst($item->status)); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            
                            <td class="px-6 py-4 text-right font-bold text-gray-900 whitespace-nowrap">
                                Rp <?php echo e(number_format($item->jumlah_pengajuan, 0, ',', '.')); ?>

                            </td>

                            
                            <td class="px-6 py-4 text-right font-bold text-red-700 whitespace-nowrap">
                                <?php if($item->status == 'rejected'): ?>
                                    <span class="text-gray-400 decoration-line-through text-xs mr-1">
                                        Rp <?php echo e(number_format($item->jumlah_pengajuan, 0, ',', '.')); ?>

                                    </span>
                                <br>
                                    <span class="text-gray-900">Rp 0</span> 
                                <?php else: ?>
                                        Rp <?php echo e(number_format($item->sisa_tagihan, 0, ',', '.')); ?>

                                <?php endif; ?>
                            </td>

                            
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    
                                    
                                    <?php if($item->status == 'approved'): ?>
                                        <a href="<?php echo e(route('pinjaman.download', $item->id)); ?>" class="text-blue-600 hover:text-blue-800" title="Download Bukti">
                                            <i class="ph-bold ph-file-pdf text-xl"></i>
                                        </a>
                                    <?php endif; ?>

                                    
                                    <?php if($item->status == 'approved' && $item->sisa_tagihan > 0): ?>
                                    
                                <a href="<?php echo e(route('pinjaman.riwayat', $item->id)); ?>" 
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-md transition shadow-sm">
                                    <i class="ph-bold ph-list-bullets"></i> Lihat Tagihan
                                </a>
                                    <?php endif; ?>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400 italic">
                                Belum ada riwayat pinjaman.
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/user/pinjaman.blade.php ENDPATH**/ ?>