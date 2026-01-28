<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Bayar Angsuran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Bayar Angsuran']); ?>

    
    <div class="max-w-2xl mx-auto" 
         x-data="{ 
            selectedMethod: null,
            
            // STATE UNTUK FILE UPLOAD
            fileName: null,
            fileSize: null,
            previewUrl: null,

            // 1. FUNGSI PILIH BANK (TOGGLE)
            toggle(method) {
                if (this.selectedMethod && this.selectedMethod.id === method.id) {
                    this.selectedMethod = null; 
                } else {
                    this.selectedMethod = method; 
                }
            },

            // 2. FUNGSI HANDLE FILE UPLOAD
            handleFile(event) {
                const file = event.target.files[0];
                if (file) {
                    this.fileName = file.name;
                    // Konversi ukuran ke KB/MB
                    if(file.size < 1024 * 1024) {
                        this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
                    } else {
                        this.fileSize = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
                    }
                    // Buat URL Preview gambar
                    this.previewUrl = URL.createObjectURL(file);
                }
            },

            // 3. FUNGSI HAPUS FILE
            removeFile() {
                this.fileName = null;
                this.fileSize = null;
                this.previewUrl = null;
                document.getElementById('fileUploadInput').value = ''; // Reset input asli
            }
         }">
        
        
        <div class="mb-6">
            <a href="<?php echo e(route('pinjaman.riwayat', $pinjaman->id)); ?>" class="text-sm font-bold text-gray-500 hover:text-red-700 flex items-center gap-2 mb-2 transition">
                <i class="ph-bold ph-arrow-left"></i> Kembali ke Rincian
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Form Pembayaran</h1>
            <p class="text-gray-500 text-sm">Pilih metode pembayaran di bawah ini.</p>
        </div>

        <div class="grid gap-6">
            
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3">1. Pilih Metode Pembayaran</label>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div @click='toggle(<?php echo json_encode($method, 15, 512) ?>)'
                             :class="selectedMethod && selectedMethod.id == <?php echo e($method->id); ?> ? 'ring-2 ring-red-600 bg-red-50 border-red-600' : 'border-gray-200 hover:border-red-300 hover:shadow-md'"
                             class="cursor-pointer bg-white border rounded-xl p-4 flex flex-col items-center justify-center transition-all duration-200 h-28 group relative overflow-hidden select-none">
                            
                            <img src="<?php echo e(asset($method->logo)); ?>" 
                                 alt="<?php echo e($method->nama_bank); ?>" 
                                 class="h-10 object-contain mb-2 group-hover:scale-110 transition-transform">
                            
                            <span class="text-xs font-bold text-gray-600 text-center"><?php echo e($method->nama_bank); ?></span>
                            
                            <div x-show="selectedMethod && selectedMethod.id == <?php echo e($method->id); ?>" 
                                 x-transition.scale.origin.center
                                 class="absolute top-2 right-2 text-red-600">
                                <i class="ph-fill ph-check-circle"></i>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div x-show="selectedMethod" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-cloak 
                     class="mt-4 p-5 bg-blue-50 border border-blue-100 rounded-xl relative shadow-sm">
                    
                    <template x-if="selectedMethod && selectedMethod.jenis !== 'qris'">
                        <div>
                            <p class="text-xs font-bold text-blue-800 uppercase tracking-wide mb-1">Transfer ke:</p>
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <p class="text-2xl font-extrabold text-gray-900 tracking-tight font-mono" x-text="selectedMethod?.nomor_rekening"></p>
                                    <p class="text-sm text-gray-600">a.n <span x-text="selectedMethod?.atas_nama" class="font-semibold"></span></p>
                                </div>
                                <button type="button" 
                                        @click="navigator.clipboard.writeText(selectedMethod.nomor_rekening); alert('Nomor Salin!')"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-white border border-blue-200 text-blue-700 font-bold rounded-lg hover:bg-blue-600 hover:text-white transition-colors shadow-sm text-sm">
                                    <i class="ph-bold ph-copy text-lg"></i> SALIN
                                </button>
                            </div>
                        </div>
                    </template>

                    <template x-if="selectedMethod && selectedMethod.jenis === 'qris'">
                        <div class="flex flex-col items-center justify-center text-center">
                            <p class="text-sm font-bold text-gray-700 mb-3">Scan QR Code:</p>
                            <div class="inline-block bg-white p-2 rounded-lg border shadow-sm mb-2">
                                <img :src="'/' + selectedMethod?.logo" class="w-48 h-48 object-contain">
                            </div>
                            <p class="text-xs text-gray-500">Merchant: <span x-text="selectedMethod?.atas_nama" class="font-bold"></span></p>
                        </div>
                    </template>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-2">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <span class="text-gray-600 font-bold text-sm">Total yang Akan Dibayar</span>
                    <span class="text-xl font-extrabold text-red-600">Rp <?php echo e(number_format($totalBayar ?? $pinjaman->sisa_tagihan, 0, ',', '.')); ?></span>
                </div>

                <form action="<?php echo e(route('pembayaran.store', $pinjaman->id)); ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    <?php echo csrf_field(); ?>
                    
                    <input type="hidden" name="payment_method_id" :value="selectedMethod ? selectedMethod.id : ''">
                    <input type="hidden" name="selected_cicilan" value="<?php echo e($selectedCicilan ?? ''); ?>">

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">2. Nominal yang Dibayar</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">Rp</span>
                            <input type="number" name="jumlah_bayar" readonly 
                                   value="<?php echo e($totalBayar ?? $pinjaman->sisa_tagihan); ?>" 
                                   class="w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 font-bold text-gray-900 bg-gray-50 focus:ring-red-600 focus:border-red-600 cursor-not-allowed">
                        </div>
                        <p class="text-xs text-gray-500 mt-1 italic">*Nominal sesuai dengan tagihan yang Anda pilih sebelumnya.</p>
                    </div>

                    
                    
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">3. Upload Bukti Transfer</label>
                        
                        
                        <div x-show="!fileName" 
                             class="relative border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:bg-red-50 hover:border-red-300 transition-all cursor-pointer group">
                            
                            
                            <input type="file" 
                                   id="fileUploadInput"
                                   name="bukti_transfer" 
                                   required 
                                   accept="image/*" 
                                   @change="handleFile($event)"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                            
                            <div class="space-y-3 relative z-10">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto group-hover:bg-white group-hover:shadow-sm transition">
                                    <i class="ph-duotone ph-upload-simple text-2xl text-gray-400 group-hover:text-red-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-700 group-hover:text-red-700">Klik untuk upload foto bukti</p>
                                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Maks: 2MB</p>
                                </div>
                            </div>
                        </div>

                        
                        <div x-show="fileName" x-cloak class="mt-2">
                            <div class="bg-white border border-gray-200 rounded-xl p-3 flex items-center gap-4 relative overflow-hidden">
                                
                                
                                <div class="shrink-0 w-16 h-16 bg-gray-100 rounded-lg overflow-hidden border border-gray-100">
                                    <img :src="previewUrl" class="w-full h-full object-cover">
                                </div>

                                
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-900 truncate" x-text="fileName"></p>
                                    <p class="text-xs text-gray-500" x-text="fileSize"></p>
                                </div>

                                
                                <button type="button" @click="removeFile()" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <i class="ph-bold ph-trash text-lg"></i>
                                </button>

                                
                                <div class="absolute top-0 right-0 bg-green-500 w-3 h-3 rounded-bl-lg shadow-sm"></div>
                            </div>
                            <p class="text-xs text-green-600 font-bold mt-2 flex items-center gap-1">
                                <i class="ph-fill ph-check-circle"></i> Foto berhasil dipilih
                            </p>
                        </div>
                    </div>

                    <button type="submit" :disabled="!selectedMethod" :class="!selectedMethod ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-red-700 hover:bg-red-800 shadow-lg'" class="w-full text-white font-bold py-3 rounded-xl transition flex justify-center items-center gap-2">
                        <i class="ph-bold ph-paper-plane-right"></i> Kirim Pembayaran
                    </button>
                    
                    <p x-show="!selectedMethod" class="text-center text-xs text-red-500 font-semibold animate-pulse">*Pilih metode pembayaran dulu</p>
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/user/pembayaran/form_baru.blade.php ENDPATH**/ ?>