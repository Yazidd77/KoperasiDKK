
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<style>
    /* Mengubah background dan border Select2 agar mirip input bg-gray-50 */
    .select2-container .select2-selection--single {
        background-color: #f9fafb !important; /* bg-gray-50 */
        border: 1px solid #e5e7eb !important; /* border-gray-200 */
        border-radius: 0.75rem !important; /* rounded-xl */
        height: 48px !important; /* Tinggi disamakan dengan input lain */
        display: flex !important;
        align-items: center !important;
    }

    /* Mengubah warna teks placeholder */
    .select2-container .select2-selection--single .select2-selection__rendered {
        color: #111827 !important; /* text-gray-900 */
        padding-left: 12px !important;
        font-size: 0.875rem !important; /* text-sm */
    }

    /* Menghilangkan panah default Select2 dan merapikannya */
    .select2-container .select2-selection--single .select2-selection__arrow {
        height: 46px !important;
        right: 10px !important;
    }
</style>

<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Input Simpanan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Input Simpanan']); ?>

    <div class="w-full max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-2">
            <form action="<?php echo e(route('verifikator.simpanan.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    
                    
                    <div class="bg-red-700 px-6 py-4 border-b border-red-800 flex justify-between items-center">
                        <h1 class="text-lg font-bold text-white flex items-center gap-2">
                            <i class="ph-bold ph-plus-circle"></i> Input Setoran Baru
                        </h1>
                        <a href="<?php echo e(route('verifikator.dashboard')); ?>" class="text-white/80 hover:text-white text-sm font-medium transition flex items-center gap-1">
                            <i class="ph-bold ph-x"></i> Batal
                        </a>
                    </div>

                    <div class="p-6 space-y-6">
                        
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Anggota <span class="text-red-600">*</span></label>
                            <select name="user_id" id="select-anggota" required class="w-full">
                                <option value="">-- Cari Nama / NIK --</option>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($user->id); ?>">
                                        <?php echo e($user->profile->nama_lengkap ?? $user->name); ?> (NIK: <?php echo e($user->profile->nik ?? '-'); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Simpanan <span class="text-red-600">*</span></label>
                                <select name="jenis_simpanan" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-red-600 focus:border-red-600 focus:bg-white block p-3 transition-colors text-sm">
                                    <option value="wajib">Simpanan Wajib</option>
                                    <option value="pokok">Simpanan Pokok</option>
                                    <option value="sukarela">Simpanan Sukarela</option>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Metode Bayar <span class="text-red-600">*</span></label>
                                <select name="metode_bayar" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-red-600 focus:border-red-600 focus:bg-white block p-3 transition-colors text-sm">
                                    <option value="potong_gaji">Potong Gaji</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="tunai">Setor Tunai</option>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nominal (Rp) <span class="text-red-600">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">Rp</span>
                                    <input type="number" name="jumlah" required placeholder="100000"
                                           class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-red-600 focus:border-red-600 focus:bg-white block pl-10 p-3 transition-colors text-sm font-semibold">
                                </div>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal <span class="text-red-600">*</span></label>
                                <input type="date" name="tanggal_bayar" value="<?php echo e(date('Y-m-d')); ?>" required
                                       class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-red-600 focus:border-red-600 focus:bg-white block p-3 transition-colors text-sm">
                            </div>

                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Catatan</label>
                                <textarea name="keterangan" rows="2" placeholder="Opsional..." 
                                          class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl focus:ring-red-600 focus:border-red-600 focus:bg-white block p-3 transition-colors text-sm resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="px-6 py-4 bg-gray-50 text-right border-t border-gray-200">
                        <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-red-700/20 text-sm transition flex items-center justify-center gap-2 ml-auto hover:scale-[1.02] active:scale-95">
                            <i class="ph-bold ph-floppy-disk"></i> SIMPAN DATA
                        </button>
                    </div>
                </div>
            </form>
        </div>

        
        <div class="lg:col-span-1">
            
            <div id="card-riwayat" class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden h-fit hidden opacity-0 transition-opacity duration-500">
                <div class="bg-gray-800 px-5 py-4 border-b border-gray-700">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i class="ph-fill ph-file-text text-yellow-400"></i> 
                        Pinjaman Disetujui
                    </h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-500 font-bold uppercase border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3 text-center">Tenor</th>
                                <th class="px-4 py-3 text-right">Sisa Tagihan</th>
                            </tr>
                        </thead>
                        <tbody id="table-body-riwayat" class="divide-y divide-gray-100 text-gray-700 bg-white">
                            
                        </tbody>
                    </table>
                </div>
                
                <div id="loading-text" class="hidden p-4 text-center text-xs text-gray-400 italic">Mengambil data pinjaman...</div>
                <div id="empty-text" class="hidden p-4 text-center text-xs text-gray-400 italic">
                    Anggota ini tidak memiliki pinjaman aktif/disetujui.
                </div>
            </div>

            
            <div id="placeholder-text" class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center text-gray-400 h-full flex flex-col items-center justify-center min-h-[200px]">
                <div class="bg-white p-4 rounded-full shadow-sm mb-3">
                    <i class="ph-duotone ph-user-focus text-3xl text-red-300"></i>
                </div>
                <p class="text-sm font-medium text-gray-500">Pilih anggota dahulu</p>
                <p class="text-xs text-gray-400 mt-1">Data pinjaman akan muncul di sini.</p>
            </div>
        </div>

    </div>

    
    <script>
        $(document).ready(function() {
            // 1. Aktifkan Select2
            $('#select-anggota').select2({
                placeholder: "Ketik Nama / NIK...",
                allowClear: true,
                width: '100%'
            });

            // 2. Event saat Nama Dipilih
            $('#select-anggota').on('change', function() {
                let userId = $(this).val();
                let cardRiwayat = $('#card-riwayat');
                let placeholder = $('#placeholder-text');
                let tbody = $('#table-body-riwayat');
                let loading = $('#loading-text');
                let empty = $('#empty-text');

                if (!userId) {
                    cardRiwayat.addClass('hidden opacity-0').removeClass('opacity-100');
                    placeholder.removeClass('hidden');
                    return;
                }

                placeholder.addClass('hidden');
                cardRiwayat.removeClass('hidden');
                setTimeout(() => cardRiwayat.addClass('opacity-100'), 50);
                
                tbody.html('');
                loading.removeClass('hidden');
                empty.addClass('hidden');

                // 3. Panggil AJAX ke Controller (Data PINJAMAN)
                fetch(`/verifikator/simpanan/history/${userId}`)
                    .then(response => response.json())
                    .then(data => {
                        loading.addClass('hidden');

                        if (data.length === 0) {
                            empty.removeClass('hidden');
                        } else {
                            data.forEach(item => {
                                // Format Tanggal
                                let date = new Date(item.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: '2-digit'});
                                
                                // Format Rupiah Sisa Tagihan
                                let sisa = new Intl.NumberFormat('id-ID').format(item.sisa_tagihan);
                                
                                let row = `
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-3 font-medium">${date}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-red-50 text-red-700 px-2 py-0.5 rounded text-[10px] font-bold border border-red-100">
                                                ${item.durasi_bulan} Bln
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold text-gray-900">Rp ${sisa}</td>
                                    </tr>
                                `;
                                tbody.append(row);
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        loading.text('Gagal memuat data.');
                    });
            });
        });
    </script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/verifikator/simpanan/create.blade.php ENDPATH**/ ?>