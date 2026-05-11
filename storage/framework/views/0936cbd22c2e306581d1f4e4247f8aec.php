<?php $__env->startSection('page-title', 'Kelola Sertifikat'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center space-x-4">
        <form action="<?php echo e(route('admin.certificates.index')); ?>" method="GET" class="flex gap-2">
            <input type="text" name="search" placeholder="Cari sertifikat..." 
                   value="<?php echo e($search); ?>"
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
            <select name="event_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                <option value="">Semua Acara</option>
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($event->id); ?>" <?php echo e($event_id == $event->id ? 'selected' : ''); ?>><?php echo e($event->nama_acara_singkat); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="px-6 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">Filter</button>
        </form>
    </div>
    <div class="flex gap-3">
        <button onclick="document.getElementById('importModal').classList.remove('hidden')" class="px-6 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 font-semibold flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            <span>Import Excel</span>
        </button>
        <a href="<?php echo e(route('admin.certificates.create')); ?>" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Manual</span>
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Sertifikat</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Peserta</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Institusi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peran</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acara</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php $__empty_1 = true; $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-ui-blue"><?php echo e($cert->no_sertifikat); ?></td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($cert->nama_peserta); ?></td>
                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($cert->institusi_peserta ?? '-'); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        <?php echo e($cert->participantRole->name ?? '-'); ?>

                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($cert->event->nama_acara_singkat ?? '-'); ?></td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <?php if($cert->is_published): ?>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                    <?php else: ?>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Draft</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <form action="<?php echo e(route('admin.certificates.destroy', $cert)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500">Belum ada data sertifikat.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if($certificates->hasPages()): ?>
    <div class="mt-6"><?php echo e($certificates->links()); ?></div>
<?php endif; ?>

<!-- Import Modal -->
<div id="importModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold mb-4">Import Data Peserta dari Excel</h3>
        <form action="<?php echo e(route('admin.certificates.import-excel')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Acara</label>
                <select name="event_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($event->id); ?>"><?php echo e($event->nama_acara_singkat); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">File Excel</label>
                <input type="file" name="excel_file" accept=".xlsx,.xls" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Format: No. Sertifikat, Nama, Institusi, dll</p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">Import</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/certificates/index.blade.php ENDPATH**/ ?>