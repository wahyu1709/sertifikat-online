

<?php $__env->startSection('title', 'Edit Acara - Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Acara</h1>
        <a href="<?php echo e(route('admin.events.index')); ?>" class="text-gray-600 hover:text-gray-900">
            ← Kembali
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-4 rounded-lg">
            <h3 class="font-semibold mb-2">⚠️ Terdapat kesalahan:</h3>
            <ul class="list-disc list-inside space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.events.update', $event)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <!-- Informasi Acara -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Acara</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Acara Singkat *</label>
                    <input type="text" name="nama_acara_singkat" required value="<?php echo e(old('nama_acara_singkat', $event->nama_acara_singkat)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Acara Lengkap *</label>
                    <input type="text" name="nama_acara_lengkap" required value="<?php echo e(old('nama_acara_lengkap', $event->nama_acara_lengkap)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Acara *</label>
                    <input type="date" name="tanggal_acara" required value="<?php echo e(old('tanggal_acara', $event->tanggal_acara)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Acara *</label>
                    <input type="text" name="lokasi_acara" required value="<?php echo e(old('lokasi_acara', $event->lokasi_acara)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">SKP Acara</label>
                <input type="text" name="skp_acara" value="<?php echo e(old('skp_acara', $event->skp_acara)); ?>"
                       placeholder="Contoh: 10 SKP"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Informasi Lain</label>
                <textarea name="informasi_lain" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue"><?php echo e(old('informasi_lain', $event->informasi_lain)); ?></textarea>
            </div>
        </div>

        <!-- Konfigurasi Sertifikat -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Konfigurasi Sertifikat</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa *</label>
                    <select name="bahasa" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <option value="Indonesia" <?php echo e(old('bahasa', $event->bahasa) === 'Indonesia' ? 'selected' : ''); ?>>Indonesia</option>
                        <option value="English" <?php echo e(old('bahasa', $event->bahasa) === 'English' ? 'selected' : ''); ?>>English</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Muka Desain *</label>
                    <select name="muka_desain" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <option value="1 Muka" <?php echo e(old('muka_desain', $event->muka_desain) === '1 Muka' ? 'selected' : ''); ?>>1 Muka</option>
                        <option value="2 Muka" <?php echo e(old('muka_desain', $event->muka_desain) === '2 Muka' ? 'selected' : ''); ?>>2 Muka</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Orientasi Kertas *</label>
                    <select name="orientasi_kertas" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <option value="Landscape" <?php echo e(old('orientasi_kertas', $event->orientasi_kertas) === 'Landscape' ? 'selected' : ''); ?>>Landscape</option>
                        <option value="Portrait" <?php echo e(old('orientasi_kertas', $event->orientasi_kertas) === 'Portrait' ? 'selected' : ''); ?>>Portrait</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Aksi *</label>
                <select name="tipe_aksi" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                    <option value="Generate" <?php echo e(old('tipe_aksi', $event->tipe_aksi) === 'Generate' ? 'selected' : ''); ?>>Generate</option>
                    <option value="Upload" <?php echo e(old('tipe_aksi', $event->tipe_aksi) === 'Upload' ? 'selected' : ''); ?>>Upload</option>
                </select>
            </div>
        </div>

        <!-- Upload Template -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Upload Template</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Template Depan</label>
                    <?php if($event->template_depan_path): ?>
                        <div class="mb-2">
                            <img src="<?php echo e(asset('storage/' . $event->template_depan_path)); ?>" alt="Template Depan" class="h-32 rounded border">
                            <p class="text-xs text-gray-500 mt-1">File saat ini</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="template_depan" accept="image/png,image/jpeg,.jpg,.jpeg"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                    <p class="text-xs text-gray-500 mt-1">PNG/JPG max 10MB (kosongkan jika tidak ingin mengganti)</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Template Belakang</label>
                    <?php if($event->template_belakang_path): ?>
                        <div class="mb-2">
                            <img src="<?php echo e(asset('storage/' . $event->template_belakang_path)); ?>" alt="Template Belakang" class="h-32 rounded border">
                            <p class="text-xs text-gray-500 mt-1">File saat ini</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="template_belakang" accept="image/png,image/jpeg,.jpg,.jpeg"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                    <p class="text-xs text-gray-500 mt-1">PNG/JPG max 10MB (opsional)</p>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end space-x-4">
            <a href="<?php echo e(route('admin.events.index')); ?>" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">Update Acara</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/events/edit.blade.php ENDPATH**/ ?>