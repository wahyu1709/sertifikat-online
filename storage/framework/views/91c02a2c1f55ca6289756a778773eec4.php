<?php $__env->startSection('page-title', 'Tambah Sertifikat'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('admin.certificates.index')); ?>" class="text-ui-blue hover:text-blue-800">&larr; Kembali</a>
    </div>

    <form action="<?php echo e(route('admin.certificates.store')); ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-8">
        <?php echo csrf_field(); ?>
        
        <div class="space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Sertifikat *</label>
                    <input type="text" name="no_sertifikat" required value="<?php echo e(old('no_sertifikat')); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Acara *</label>
                    <select name="event_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <option value="">Pilih Acara</option>
                        <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($event->id); ?>"><?php echo e($event->nama_acara_singkat); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Peserta *</label>
                <input type="text" name="nama_peserta" required value="<?php echo e(old('nama_peserta')); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Institusi Peserta</label>
                <input type="text" name="institusi_peserta" value="<?php echo e(old('institusi_peserta')); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Peran *</label>
                    <select name="participant_role_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role->id); ?>"><?php echo e($role->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Poin SKP</label>
                    <input type="number" name="skp_poin_peserta" value="<?php echo e(old('skp_poin_peserta', 0)); ?>" min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Detail Kepesertaan</label>
                <input type="text" name="detail_kepesertaan" value="<?php echo e(old('detail_kepesertaan')); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Sertifikat (PNG/JPG)</label>
                <input type="file" name="sertifikat_file" accept="image/png,image/jpeg"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                <p class="text-xs text-gray-500 mt-1">Optional - Upload jika menggunakan opsi "Upload PDF dari Server"</p>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="<?php echo e(route('admin.certificates.index')); ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-semibold">
                    Simpan Sertifikat
                </button>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/certificates/create.blade.php ENDPATH**/ ?>