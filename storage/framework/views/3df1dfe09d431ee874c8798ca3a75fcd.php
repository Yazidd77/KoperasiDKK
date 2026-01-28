<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => ['title' => 'Edit Pengguna']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Edit Pengguna']); ?>

    <div class="w-full max-w-4xl mx-auto">

        
        <div class="flex mb-4">
            <a href="<?php echo e(route('admin.users.index')); ?>" 
               class="inline-flex items-center gap-2 text-sm font-bold text-red-800 hover:text-red-700 transition-colors">
                <i class="ph-bold ph-arrow-left"></i>
                Batal
            </a>
        </div>

        
        
        <form action="<?php echo e(route('admin.users.update', $user->id)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                
                
                <div class="bg-red-700 px-6 py-6 border-b border-red-800">
                    <h1 class="text-xl lg:text-2xl font-extrabold text-white">Edit Data Pengguna</h1>
                    <p class="text-white/85 mt-1 text-sm">
                        Perbarui data login, foto profil, dan biodata lengkap anggota.
                    </p>
                </div>

                
                <div class="p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-red-700 shrink-0 border border-red-100">
                            <i class="ph-fill ph-lock-key text-xl"></i>
                        </div>
                        <h3 class="text-lg font-extrabold text-gray-900">Akses Login</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">Email</label>
                            <input type="email" name="email" value="<?php echo e($user->email); ?>" required class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">Role</label>
                            <select name="role" required class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                                <option value="user" <?php echo e($user->role == 'user' ? 'selected' : ''); ?>>Anggota</option>
                                <option value="verifikator" <?php echo e($user->role == 'verifikator' ? 'selected' : ''); ?>>Bendahara</option>
                                <option value="admin" <?php echo e($user->role == 'admin' ? 'selected' : ''); ?>>Admin</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-800 mb-2">Reset Password (Opsional)</label>
                            <input type="password" name="password" placeholder="Isi hanya jika ingin mengganti password" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                        </div>
                    </div>
                </div>

                <div class="h-px bg-gray-100"></div>

                
                <div class="p-6 lg:p-8 bg-gray-50/50">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-red-700 shrink-0 border border-red-100">
                            <i class="ph-fill ph-image text-xl"></i>
                        </div>
                        <h3 class="text-lg font-extrabold text-gray-900">Foto Profil</h3>
                    </div>

                    <div class="flex items-start gap-6">
                        
                        <div class="shrink-0">
                            <?php if($user->profile && $user->profile->foto): ?>
                                <img src="<?php echo e(asset('storage/fotos/' . $user->profile->foto)); ?>" 
                                     class="h-24 w-24 rounded-2xl object-cover border-2 border-white shadow-md">
                            <?php else: ?>
                                <div class="h-24 w-24 rounded-2xl bg-white border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400">
                                    <i class="ph-fill ph-user text-4xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="flex-1">
                            <label class="block text-sm font-bold text-gray-800 mb-2">Ganti Foto</label>
                            <input type="file" name="foto" accept="image/*" 
                                   class="block w-full text-sm text-gray-500
                                   file:mr-4 file:py-2.5 file:px-4
                                   file:rounded-xl file:border-0
                                   file:text-sm file:font-bold
                                   file:bg-red-50 file:text-red-700
                                   hover:file:bg-red-100
                                   cursor-pointer border border-gray-300 rounded-xl bg-white
                                   focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500
                                   "/>
                            <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, JPEG. Maksimal ukuran 2MB.</p>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-gray-100"></div>

                
                <div class="p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="h-10 w-10 rounded-xl bg-red-50 flex items-center justify-center text-red-700 shrink-0 border border-red-100">
                            <i class="ph-fill ph-identification-card text-xl"></i>
                        </div>
                        <h3 class="text-lg font-extrabold text-gray-900">Biodata Lengkap</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">Nama Lengkap</label>
                            <input type="text" name="nama" value="<?php echo e($user->profile?->nama_lengkap); ?>" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">NIK</label>
                            <input type="text" name="nik" value="<?php echo e($user->profile?->nik); ?>" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                                <option value="" disabled selected>Pilih Gender</option>
                                <option value="L" <?php echo e($user->profile?->jenis_kelamin == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                                <option value="P" <?php echo e($user->profile?->jenis_kelamin == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">Unit Kerja</label>
                            <input type="text" name="unit_kerja" value="<?php echo e($user->profile?->unit_kerja); ?>" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">No HP</label>
                            <input type="text" name="no_hp" value="<?php echo e($user->profile?->no_hp); ?>" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-800 mb-2">Alamat</label>
                            <textarea name="alamat" rows="2" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm"><?php echo e($user->profile?->alamat); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-gray-100"></div>

                
                <div class="p-6 lg:p-8">
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
                         <div>
                             <label class="block text-sm font-bold text-gray-800 mb-2">Nama Bank</label>
                             <input type="text" name="nama_bank" value="<?php echo e($user->profile?->nama_bank); ?>" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                         </div>
                         <div>
                             <label class="block text-sm font-bold text-gray-800 mb-2">No Rekening</label>
                             <input type="text" name="no_rekening" value="<?php echo e($user->profile?->nomor_rekening); ?>" class="w-full rounded-xl border-gray-300 py-3 px-4 text-gray-900 shadow-sm focus:border-red-600 focus:ring-red-600 text-sm">
                         </div>
                     </div>
                </div>

                
                <div class="px-6 lg:px-8 py-5 border-t border-gray-200 bg-gray-50 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-sm font-bold text-white bg-red-700 py-3 px-8 rounded-xl shadow-sm hover:bg-red-800 transition-transform active:scale-[0.98]">
                        <i class="ph-bold ph-floppy-disk"></i> SIMPAN PERUBAHAN
                    </button>
                </div>

            </div>
        </form>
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
<?php endif; ?><?php /**PATH C:\PKL\KoperasiDinkes\Koperasi-Dinkes\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>