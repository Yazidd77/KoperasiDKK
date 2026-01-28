<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Verifikasi Pembayaran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Verifikasi Pembayaran']); ?>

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
                <?php $__empty_1 = true; $__currentLoopData = $pembayaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4"><?php echo e(\Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y')); ?></td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900"><?php echo e($item->pinjaman->user->profile->nama_lengkap); ?></div>
                            <div class="text-xs text-gray-500">Sisa Hutang: Rp <?php echo e(number_format($item->pinjaman->sisa_tagihan, 0, ',', '.')); ?></div>
                        </td>
                        <td class="px-6 py-4 font-bold text-green-600">
                            Rp <?php echo e(number_format($item->jumlah_bayar, 0, ',', '.')); ?>

                        </td>
                        <td class="px-6 py-4">
                            <a href="<?php echo e(asset('storage/' . $item->bukti_transfer)); ?>" target="_blank" class="text-blue-600 hover:underline text-xs flex items-center gap-1">
                                <i class="ph-bold ph-image"></i> Lihat Foto
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-2">
                            
                            <form action="<?php echo e(route('verifikator.pembayaran.approve', $item->id)); ?>" method="POST" onsubmit="return confirm('Yakin data sudah benar? Saldo hutang akan dipotong.')">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-green-700 shadow-sm">
                                    <i class="ph-bold ph-check"></i> Terima
                                </button>
                            </form>
                            
                            <form action="<?php echo e(route('verifikator.pembayaran.reject', $item->id)); ?>" method="POST" onsubmit="return confirm('Tolak pembayaran ini?')">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-200">
                                    <i class="ph-bold ph-x"></i> Tolak
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400 italic">Belum ada pembayaran baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/verifikator/pembayaran/index.blade.php ENDPATH**/ ?>