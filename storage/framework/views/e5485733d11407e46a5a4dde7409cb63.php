<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Rincian Tagihan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rincian Tagihan']); ?>

    <div class="max-w-3xl mx-auto min-h-screen pb-32" 
         x-data="{ 
            // 1. DATA
            unpaidBills: <?php echo e($pinjaman->cicilans->where('status', 'belum_bayar')->sortBy('angsuran_ke')->values()->map(function($item) {
                return ['id' => $item->id, 'nominal' => $item->jumlah_tagihan, 'bulan' => $item->angsuran_ke];
            })); ?>,

            selectedIds: [], 
            totalBayar: 0,
            
            // 2. LOGIKA PILIH SEMUA
            toggleAll() {
                if (this.selectedIds.length === this.unpaidBills.length) {
                    this.selectedIds = [];
                    this.totalBayar = 0;
                } else {
                    this.selectedIds = this.unpaidBills.map(bill => bill.id);
                    this.totalBayar = this.unpaidBills.reduce((sum, bill) => sum + parseFloat(bill.nominal), 0);
                }
            },

            // 3. LOGIKA KLIK SATUAN
            toggleSelection(id, nominal) {
                const index = this.unpaidBills.findIndex(bill => bill.id === id);

                if (this.selectedIds.includes(id)) {
                    // UNCHECK
                    const nextBill = this.unpaidBills[index + 1];
                    if (nextBill && this.selectedIds.includes(nextBill.id)) {
                        alert('Mohon hapus centang secara berurutan dari bulan terakhir.');
                        return; 
                    }
                    this.selectedIds = this.selectedIds.filter(item => item !== id);
                    this.totalBayar -= nominal;
                } else {
                    // CHECK
                    if (index > 0) {
                        const prevBill = this.unpaidBills[index - 1];
                        if (!this.selectedIds.includes(prevBill.id)) {
                            alert('Harap bayar berurutan. Centang Bulan ke-' + prevBill.bulan + ' dulu.');
                            return;
                        }
                    }
                    this.selectedIds.push(id);
                    this.totalBayar += nominal;
                }
            },
            
            formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID').format(angka);
            }
         }">

        
        <div class="flex items-center justify-between mb-6">
            <a href="<?php echo e(route('pinjaman.index')); ?>" class="text-gray-500 hover:text-red-700 font-bold text-sm flex items-center gap-2 transition">
                <i class="ph-bold ph-arrow-left"></i> Kembali
            </a>
            <h1 class="text-xl font-bold text-gray-900">Rincian Tagihan</h1>
        </div>

        
        <div class="bg-red-700 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden mb-8">
            <div class="relative z-10">
                <p class="text-red-100 text-sm font-medium mb-1">Sisa Tagihan Pokok</p>
                <h2 class="text-3xl font-extrabold mb-4">Rp <?php echo e(number_format($pinjaman->sisa_tagihan, 0, ',', '.')); ?></h2>
                
                <div class="flex gap-4 text-xs font-medium opacity-90">
                    <div class="bg-white/20 px-3 py-1.5 rounded-lg backdrop-blur-sm border border-white/10">
                        Total Pinjaman: Rp <?php echo e(number_format($pinjaman->jumlah_pengajuan, 0, ',', '.')); ?>

                    </div>
                    <div class="bg-white/20 px-3 py-1.5 rounded-lg backdrop-blur-sm border border-white/10">
                        Tenor: <?php echo e($pinjaman->durasi_bulan); ?> Bulan
                    </div>
                </div>
            </div>
            <i class="ph-duotone ph-wallet absolute -right-6 -bottom-8 text-[10rem] text-white/10 rotate-12"></i>
        </div>

        
        <div class="space-y-4">
            
            
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-bold text-gray-800 text-lg">Pilih Tagihan</h3>

                
                <div x-show="unpaidBills.length > 0">
                    <button type="button" 
                            @click="toggleAll()"
                            class="text-sm font-bold px-4 py-2.5 rounded-xl border-2 transition-all duration-200 flex items-center gap-2 shadow-sm transform active:scale-95"
                            :class="selectedIds.length === unpaidBills.length 
                                ? 'bg-gray-100 text-gray-500 border-gray-200 hover:bg-gray-200' 
                                : 'bg-red-50 text-red-700 border-red-200 hover:bg-red-100 hover:border-red-300'">
                        
                        <i class="text-xl" :class="selectedIds.length === unpaidBills.length ? 'ph-bold ph-x' : 'ph-bold ph-check-circle'"></i>
                        <span x-text="selectedIds.length === unpaidBills.length ? 'Batalkan Semua' : 'Lunasi Semua Tagihan'"></span>
                    </button>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $pinjaman->cicilans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cicilan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="relative bg-white border rounded-xl p-4 flex items-center gap-4 transition-all duration-200 overflow-hidden
                            <?php echo e($cicilan->status == 'lunas' ? 'border-gray-200 bg-gray-50 opacity-80' : ''); ?>

                            <?php echo e($cicilan->status == 'menunggu_verifikasi' ? 'border-yellow-200 bg-yellow-50' : ''); ?>

                            <?php echo e($cicilan->status == 'belum_bayar' ? 'border-gray-200 hover:border-red-300 hover:shadow-sm' : ''); ?>

                            "
                     :class="selectedIds.includes(<?php echo e($cicilan->id); ?>) ? 'ring-1 ring-red-500 border-red-500 bg-red-50' : ''">

                    
                    <?php if($cicilan->status == 'belum_bayar'): ?>
                        <div class="absolute inset-0 cursor-pointer z-10"
                             @click="toggleSelection(<?php echo e($cicilan->id); ?>, <?php echo e($cicilan->jumlah_tagihan); ?>)">
                        </div>
                    <?php endif; ?>

                    
                    <div class="shrink-0 relative z-20 w-6 h-6">
                        <?php if($cicilan->status == 'belum_bayar'): ?>
                            
                            <div class="relative w-full h-full">
                                
                                <input type="checkbox" 
                                       class="peer appearance-none w-full h-full border-2 border-gray-300 rounded-md checked:bg-red-600 checked:border-red-600 focus:ring-0 transition-all duration-200 pointer-events-none"
                                       :checked="selectedIds.includes(<?php echo e($cicilan->id); ?>)">
                                
                                
                                
                                <i class="ph-bold ph-check text-white absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 text-sm pointer-events-none transition-opacity duration-200 leading-none"></i>
                            </div>
                        <?php elseif($cicilan->status == 'lunas'): ?>
                            <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center -ml-1">
                                <i class="ph-fill ph-check-circle text-xl"></i>
                            </div>
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center -ml-1">
                                <i class="ph-fill ph-clock text-xl"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">
                                        Bulan ke-<?php echo e($cicilan->angsuran_ke); ?>

                                    </span>
                                    <?php if($cicilan->jatuh_tempo < now() && $cicilan->status == 'belum_bayar'): ?>
                                        <span class="bg-red-100 text-red-700 text-[10px] font-bold px-1.5 py-0.5 rounded">TELAT</span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    Rp <?php echo e(number_format($cicilan->jumlah_tagihan, 0, ',', '.')); ?>

                                </h3>
                            </div>

                            <div class="text-right">
                                <?php if($cicilan->status == 'lunas'): ?>
                                    <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg border border-green-100">LUNAS</span>
                                <?php elseif($cicilan->status == 'menunggu_verifikasi'): ?>
                                    <span class="text-xs font-bold text-yellow-700 bg-yellow-50 px-2 py-1 rounded-lg border border-yellow-100">DIPROSES</span>
                                <?php else: ?>
                                    <p class="text-xs text-gray-400">Jatuh Tempo</p>
                                    <p class="text-xs font-medium <?php echo e($cicilan->jatuh_tempo < now() ? 'text-red-600' : 'text-gray-600'); ?>">
                                        <?php echo e(\Carbon\Carbon::parse($cicilan->jatuh_tempo)->translatedFormat('d M Y')); ?>

                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-12 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                    <i class="ph-duotone ph-invoice text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada tagihan.</p>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-[0_-8px_30px_rgba(0,0,0,0.08)] z-40"
             x-show="true" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0">
            
            <div class="max-w-3xl mx-auto flex justify-between items-center gap-4">
                <div class="flex-1">
                    <p class="text-xs text-gray-500 font-medium mb-0.5">Total Pembayaran</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-sm font-bold text-red-600">Rp</span>
                        <span class="text-2xl font-extrabold text-gray-900" x-text="formatRupiah(totalBayar)">0</span>
                    </div>
                </div>

                <form action="<?php echo e(route('pembayaran.create', $pinjaman->id)); ?>" method="GET">
                    <input type="hidden" name="selected_cicilan" :value="selectedIds.join(',')">
                    <input type="hidden" name="total_bayar" :value="totalBayar">

                    <button type="submit" 
                            :disabled="totalBayar <= 0"
                            :class="totalBayar > 0 ? 'bg-red-700 hover:bg-red-800 text-white shadow-lg shadow-red-700/30 hover:-translate-y-0.5' : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
                            class="px-8 py-3.5 rounded-xl font-bold transition-all duration-200 flex items-center gap-2 text-sm sm:text-base">
                        <span>Bayar Sekarang</span>
                        <i class="ph-bold ph-arrow-right"></i>
                    </button>
                </form>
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/user/pinjaman/riwayat_angsuran.blade.php ENDPATH**/ ?>