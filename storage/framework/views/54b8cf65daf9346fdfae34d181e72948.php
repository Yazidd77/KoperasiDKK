<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Pengaturan Profil']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengaturan Profil']); ?>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <form action="<?php echo e(route('settings.update')); ?>" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-8">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="w-full md:w-1/3">
                    <div class="bg-white shadow-sm sm:rounded-2xl p-6 border border-gray-100 relative sticky top-8">
                        
                        <div class="text-center">
                            
                            <div class="mb-6 relative group cursor-pointer w-40 h-40 mx-auto" onclick="document.getElementById('fileInput').click()">
                                <?php if(Auth::user()->profile->foto): ?>
                                    <img id="previewImage" src="<?php echo e(asset('storage/fotos/' . Auth::user()->profile->foto)); ?>" 
                                         class="w-40 h-40 rounded-full object-cover border-4 border-gray-100 shadow-lg group-hover:opacity-75 transition-opacity">
                                <?php else: ?>
                                    <div id="initialAvatar" class="w-40 h-40 bg-blue-50 rounded-full flex items-center justify-center text-5xl font-bold text-blue-600 border-4 border-white shadow-lg group-hover:opacity-75 transition-opacity">
                                        <?php echo e(substr(Auth::user()->profile->nama_lengkap ?? Auth::user()->email, 0, 1)); ?>

                                    </div>
                                    <img id="previewImage" class="hidden w-40 h-40 rounded-full object-cover border-4 border-white shadow-lg">
                                <?php endif; ?>

                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/50 p-2 rounded-full text-white backdrop-blur-sm">
                                        <i class="ph-bold ph-camera text-2xl"></i>
                                    </div>
                                </div>
                            </div>

                            <input type="file" id="fileInput" name="foto" class="hidden" accept="image/*" onchange="previewFile()">
                            
                            <button type="button" onclick="document.getElementById('fileInput').click()" class="text-sm text-red-600 font-bold hover:underline mb-4">
                                Ubah Foto Profil
                            </button>

                            <h2 class="text-xl font-extrabold text-gray-900"><?php echo e(Auth::user()->profile->nama_lengkap); ?></h2>
                            <p class="text-sm text-gray-500 font-medium uppercase tracking-wider mb-6">ANGGOTA KOPERASI</p>
                        </div>

                        
                        <div class="space-y-4 border-t border-gray-100 pt-6 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">NIK</span>
                                <span class="font-bold text-gray-800"><?php echo e(Auth::user()->profile->nik); ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Email</span>
                                <span class="font-bold text-gray-800 truncate max-w-[150px]" title="<?php echo e(Auth::user()->email); ?>"><?php echo e(Auth::user()->email); ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 font-medium">Status</span>
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-lg uppercase">
                                    <?php echo e(Auth::user()->status); ?>

                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                
                <div class="w-full md:w-2/3">
                    <div class="bg-white shadow-sm sm:rounded-2xl p-8 border border-gray-100 h-full">
                        
                        
                        <div class="flex items-center mb-6 pb-4 border-b border-gray-100">
                            <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center text-red-600 mr-4">
                                <i class="ph-bold ph-user-gear text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Edit Data Anggota</h3>
                                <p class="text-sm text-gray-500">Perbarui informasi kontak dan keamanan akun.</p>
                            </div>
                        </div>

                        
                        <?php if(session('success')): ?>
                            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                                <i class="ph-fill ph-check-circle text-xl"></i>
                                <span class="font-medium text-sm"><?php echo e(session('success')); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="space-y-6">
                            

                            
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP (WhatsApp)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ph-fill ph-whatsapp-logo text-green-500 text-lg"></i>
                                    </div>
                                    <input type="number" name="no_hp" value="<?php echo e(old('no_hp', Auth::user()->profile->no_hp)); ?>" 
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-800" required>
                                </div>
                            </div>

                            
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Domisili</label>
                                <textarea name="alamat" rows="3" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-800 resize-none" required><?php echo e(old('alamat', Auth::user()->profile->alamat)); ?></textarea>
                            </div>

                            <hr class="border-gray-100 my-8">

                            
                            <div>
                                <h4 class="text-md font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <i class="ph-bold ph-lock-key text-red-600"></i> Keamanan Akun
                                </h4>
                                <div class="p-4 bg-yellow-50 rounded-xl border border-yellow-100 mb-4">
                                    <p class="text-xs text-yellow-700">Kosongkan bagian ini jika tidak ingin mengubah password.</p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2">Password Saat Ini</label>
                                        <input type="password" name="current_password" placeholder="Masukkan password lama"
                                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-800">
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Password Baru</label>
                                            <input type="password" name="password" placeholder="Minimal 8 karakter"
                                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-800">
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Ulangi Password Baru</label>
                                            <input type="password" name="password_confirmation" placeholder="Konfirmasi password"
                                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 font-medium text-gray-800">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-red-200 transition-all flex items-center gap-2 transform active:scale-95">
                                <i class="ph-bold ph-floppy-disk"></i>
                                SIMPAN PERUBAHAN
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewFile() {
            const preview = document.getElementById('previewImage');
            const initial = document.getElementById('initialAvatar');
            const file = document.getElementById('fileInput').files[0];
            const reader = new FileReader();
            reader.onloadend = function () {
                preview.src = reader.result;
                preview.classList.remove('hidden');
                if(initial) initial.classList.add('hidden');
            }
            if (file) {
                reader.readAsDataURL(file);
            }
        }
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/user/settings.blade.php ENDPATH**/ ?>