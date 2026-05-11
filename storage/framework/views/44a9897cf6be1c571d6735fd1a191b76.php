<?php $__env->startSection('page-title', 'Kelola Acara'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center space-x-4">
        <form action="<?php echo e(route('admin.events.index')); ?>" method="GET" class="flex gap-2">
            <input type="text" name="search" placeholder="Cari acara..." 
                   value="<?php echo e($search); ?>"
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                <option value="all" <?php echo e($status === 'all' ? 'selected' : ''); ?>>Semua Status</option>
                <option value="active" <?php echo e($status === 'active' ? 'selected' : ''); ?>>Aktif</option>
                <option value="inactive" <?php echo e($status === 'inactive' ? 'selected' : ''); ?>>Nonaktif</option>
            </select>
            <button type="submit" class="px-6 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">Filter</button>
        </form>
    </div>
    <a href="<?php echo e(route('admin.events.create')); ?>" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Tambah Acara</span>
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Acara</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bahasa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-ui-blue"><?php echo e($event->file_upload_id); ?></td>
                <td class="px-6 py-4">
                    <div class="text-sm font-semibold text-gray-900"><?php echo e($event->nama_acara_singkat); ?></div>
                    <div class="text-sm text-gray-500"><?php echo e(Str::limit($event->nama_acara_lengkap, 50)); ?></div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($event->tanggal_acara->format('d M Y')); ?></td>
                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e(Str::limit($event->lokasi_acara, 30)); ?></td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo e($event->bahasa === 'Indonesia' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'); ?>">
                        <?php echo e($event->bahasa); ?>

                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <?php if($event->is_active): ?>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    <?php else: ?>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Nonaktif</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <div class="flex items-center space-x-2">
                        <a href="<?php echo e(route('admin.events.edit', $event)); ?>" class="text-green-600 hover:text-green-800 font-medium">Edit</a>
                        <form action="<?php echo e(route('admin.events.destroy', $event)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus acara ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                    Belum ada data acara.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if($events->hasPages()): ?>
    <div class="mt-6">
        <?php echo e($events->links()); ?>

    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/events/index.blade.php ENDPATH**/ ?>