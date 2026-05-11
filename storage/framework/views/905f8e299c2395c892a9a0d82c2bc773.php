<?php $__env->startSection('page-title', 'Tambah Acara'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('admin.events.index')); ?>" class="text-ui-blue hover:text-blue-800">&larr; Kembali ke List Acara</a>
    </div>

    <form action="<?php echo e(route('admin.events.store')); ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-8">
        <?php echo csrf_field(); ?>
        
        <div class="space-y-6">
            <!-- Basic Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Acara (Singkat) *</label>
                        <input type="text" name="nama_acara_singkat" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Acara *</label>
                        <input type="date" name="tanggal_acara" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Acara (Lengkap) *</label>
                    <textarea name="nama_acara_lengkap" rows="3" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent"></textarea>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Acara *</label>
                    <input type="text" name="lokasi_acara" required placeholder="Contoh: Online, Gedung FIK UI, dll"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                </div>
            </div>

            <!-- Additional Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Tambahan</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">SKP Acara</label>
                        <input type="text" name="skp_acara" placeholder="Contoh: 10"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa Sertifikat *</label>
                        <select name="bahasa" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                            <option value="Indonesia">Indonesia</option>
                            <option value="English">English</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Design Options -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Opsi Desain</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Muka Desain *</label>
                        <select name="muka_desain" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                            <option value="1 Muka">1 Muka</option>
                            <option value="2 Muka">2 Muka</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Orientasi Kertas *</label>
                        <select name="orientasi_kertas" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                            <option value="Landscape">Landscape</option>
                            <option value="Portrait">Portrait</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Aksi *</label>
                        <select name="tipe_aksi" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                            <option value="Generate">Generate</option>
                            <option value="Upload">Upload</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Template Upload -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload Template</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Template Depan (PNG/JPG) *</label>
                        <input type="file" name="template_depan" accept="image/png,image/jpeg" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Max 10MB</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Template Belakang (Optional)</label>
                        <input type="file" name="template_belakang" accept="image/png,image/jpeg"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Max 10MB</p>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="<?php echo e(route('admin.events.index')); ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-semibold">
                    Simpan Acara
                </button>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/events/create.blade.php ENDPATH**/ ?>