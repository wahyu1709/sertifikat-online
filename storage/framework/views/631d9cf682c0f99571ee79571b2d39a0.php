

<?php $__env->startSection('title', 'Hasil Status Pengajuan - FIK UI'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?php echo e(route('public.status.index')); ?>" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Status Pengajuan</h1>
        <p class="text-gray-200 mt-2">Email: <?php echo e($email); ?></p>
    </div>
</div>

<main class="max-w-6xl mx-auto px-4 py-12">
    <?php if($submissions->count() > 0): ?>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <p class="text-sm text-gray-600">Ditemukan <?php echo e($submissions->total()); ?> pengajuan</p>
            </div>
            <div class="divide-y divide-gray-200">
                <?php $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo e($submission->nama_kegiatan_lengkap); ?></h3>
                                <?php if($submission->status === 'BARU'): ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">BARU</span>
                                <?php elseif($submission->status === 'PENGECEKAN BERKAS'): ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">REVIEW</span>
                                <?php elseif($submission->status === 'PERLU REVISI'): ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">REVISI</span>
                                <?php elseif($submission->status === 'PROSES'): ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">PROSES</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">SELESAI</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Form No:</strong> <span class="font-mono text-ui-blue"><?php echo e($submission->form_number); ?></span>
                            </p>
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Lokasi:</strong> <?php echo e($submission->lokasi_kegiatan); ?> • 
                                <strong>Tanggal:</strong> <?php echo e($submission->tanggal_kegiatan->format('d M Y')); ?>

                            </p>
                            <p class="text-xs text-gray-500">
                                Submitted: <?php echo e($submission->created_at->format('d M Y, H:i')); ?>

                            </p>
                        </div>
                        <div class="ml-4">
                            <?php if($submission->status === 'SELESAI'): ?>
                                <a href="<?php echo e(route('public.search.index')); ?>" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">
                                    Lihat Sertifikat
                                </a>
                            <?php else: ?>
                                <span class="text-sm text-gray-500">Dalam proses</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <?php if($submissions->hasPages()): ?>
            <div class="flex justify-center">
                <?php echo e($submissions->links()); ?>

            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Pengajuan</h3>
            <p class="text-gray-600 mb-6">Belum ada pengajuan sertifikat dengan email ini.</p>
            <a href="<?php echo e(route('public.submission.create')); ?>" class="inline-block bg-ui-blue text-white px-6 py-3 rounded-xl hover:bg-ui-dark font-semibold">
                Ajukan Sertifikat Sekarang
            </a>
        </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/public/status/results.blade.php ENDPATH**/ ?>