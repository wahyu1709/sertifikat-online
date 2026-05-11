<?php $__env->startSection('title', 'Status Pengajuan - FIK UI'); ?>

<?php $__env->startSection('content'); ?>
<!-- Header -->
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?php echo e(route('home')); ?>" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Status Pengajuan</h1>
        <p class="text-gray-200 mt-2">Pantau status pengajuan sertifikat Anda</p>
    </div>
</div>

<main class="max-w-7xl mx-auto px-4 py-12">
    <!-- Search & Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <form action="<?php echo e(route('public.status.index')); ?>" method="GET" class="grid md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <input type="text" name="search" value="<?php echo e($search); ?>" 
                       placeholder="Cari berdasarkan No. Form, Nama, atau Kegiatan..."
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
            </div>
            <div>
                <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                    <option value="all">Semua Status</option>
                    <option value="BARU" <?php echo e($status === 'BARU' ? 'selected' : ''); ?>>BARU</option>
                    <option value="PENGECEKAN BERKAS" <?php echo e($status === 'PENGECEKAN BERKAS' ? 'selected' : ''); ?>>PENGECEKAN BERKAS</option>
                    <option value="PERLU REVISI" <?php echo e($status === 'PERLU REVISI' ? 'selected' : ''); ?>>PERLU REVISI</option>
                    <option value="PROSES" <?php echo e($status === 'PROSES' ? 'selected' : ''); ?>>PROSES</option>
                    <option value="SELESAI" <?php echo e($status === 'SELESAI' ? 'selected' : ''); ?>>SELESAI</option>
                </select>
            </div>
            <div class="md:col-span-3 text-right">
                <button type="submit" class="px-8 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-semibold">
                    🔍 Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Status List -->
    <?php if($submissions->count() > 0): ?>
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Form</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pengusul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan/Revisi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono font-semibold text-ui-blue"><?php echo e($submission->form_number); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($submission->nama_pengusul); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo e($submission->email_pengusul); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900"><?php echo e(Str::limit($submission->nama_kegiatan_lengkap, 50)); ?></div>
                                    <?php if($submission->event): ?>
                                        <div class="text-xs text-gray-500 mt-1"><?php echo e($submission->event->nama_acara_singkat); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo e($submission->tanggal_kegiatan->format('d M Y')); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo e($submission->created_at->diffForHumans()); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($submission->status === 'BARU'): ?>
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            BARU
                                        </span>
                                    <?php elseif($submission->status === 'PENGECEKAN BERKAS'): ?>
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            PENGECEKAN BERKAS
                                        </span>
                                    <?php elseif($submission->status === 'PERLU REVISI'): ?>
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                            PERLU REVISI
                                        </span>
                                    <?php elseif($submission->status === 'PROSES'): ?>
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                            PROSES
                                        </span>
                                    <?php elseif($submission->status === 'SELESAI'): ?>
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            SELESAI ✓
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($submission->status === 'PERLU REVISI' && $submission->informasi): ?>
                                        <div class="text-sm text-red-600 font-medium">
                                            <?php echo e(Str::limit($submission->informasi, 60)); ?>

                                        </div>
                                    <?php elseif($submission->status === 'SELESAI'): ?>
                                        <div class="text-sm text-green-600 font-medium">
                                            ✓ Siap diunduh
                                        </div>
                                    <?php else: ?>
                                        <div class="text-sm text-gray-400">-</div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if($submissions->hasPages()): ?>
            <div class="mt-8">
                <?php echo e($submissions->appends(['search' => $search, 'status' => $status])->links()); ?>

            </div>
        <?php endif; ?>
    <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Pengajuan</h3>
            <p class="text-gray-600 mb-6">Belum ada pengajuan yang ditampilkan.</p>
            <a href="<?php echo e(route('public.submission.create')); ?>" class="inline-block px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-semibold">
                Ajukan Sertifikat
            </a>
        </div>
    <?php endif; ?>

    <!-- Info Box -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
        <div class="flex items-start space-x-4">
            <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h4 class="text-sm font-semibold text-blue-900 mb-2">ℹ️ Informasi Status</h4>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li><strong>BARU</strong> - Pengajuan baru masuk dan menunggu review</li>
                    <li><strong>PENGECEKAN BERKAS</strong> - Berkas sedang diperiksa oleh admin</li>
                    <li><strong>PERLU REVISI</strong> - Ada yang perlu diperbaiki, catatan revisi ditampilkan di kolom "Catatan/Revisi"</li>
                    <li><strong>PROSES</strong> - Sertifikat sedang diproses</li>
                    <li><strong>SELESAI</strong> - Sertifikat sudah selesai dan bisa diunduh</li>
                </ul>
            </div>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/public/status/index.blade.php ENDPATH**/ ?>