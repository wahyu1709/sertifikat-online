<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Submissions -->
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Total Pengajuan</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($stats['total_submissions'])); ?></p>
                <p class="text-xs text-gray-500 mt-1"><?php echo e(number_format($stats['pending'])); ?> menunggu review</p>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- In Review -->
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Sedang Direview</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1"><?php echo e(number_format($stats['in_review'])); ?></p>
                <p class="text-xs text-gray-500 mt-1"><?php echo e(number_format($stats['needs_revision'])); ?> perlu revisi</p>
            </div>
            <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Completed -->
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Selesai</p>
                <p class="text-3xl font-bold text-green-600 mt-1"><?php echo e(number_format($stats['completed'])); ?></p>
                <p class="text-xs text-gray-500 mt-1"><?php echo e(number_format($stats['published_certificates'])); ?> sertifikat diterbitkan</p>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Events -->
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Total Acara</p>
                <p class="text-3xl font-bold text-purple-600 mt-1"><?php echo e(number_format($stats['total_events'])); ?></p>
                <p class="text-xs text-gray-500 mt-1"><?php echo e(number_format($stats['total_certificates'])); ?> total sertifikat</p>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Recent Submissions -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Pengajuan Terbaru</h3>
            <a href="<?php echo e(route('admin.submissions.index')); ?>" 
               class="text-sm text-ui-blue hover:text-blue-800 font-medium">
                Lihat Semua &rarr;
            </a>
        </div>
        <div class="p-6">
            <?php if($recentSubmissions->count() > 0): ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = $recentSubmissions->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 truncate"><?php echo e($submission->nama_pengusul); ?></p>
                            <p class="text-sm text-gray-600 truncate"><?php echo e($submission->nama_kegiatan_lengkap); ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?php echo e($submission->form_number); ?> • <?php echo e($submission->created_at->diffForHumans()); ?></p>
                        </div>
                        <div class="ml-4">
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
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">Belum ada pengajuan.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold text-gray-900">Statistik Bulanan</h3>
        </div>
        <div class="p-6">
            <?php if($monthlyStats->count() > 0): ?>
                <div class="space-y-3">
                    <?php $__currentLoopData = $monthlyStats->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-ui-blue/10 rounded-lg flex items-center justify-center">
                                <span class="text-ui-blue font-bold text-sm"><?php echo e(\Carbon\Carbon::create()->month($stat->month)->format('M')); ?></span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900"><?php echo e($stat->year); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e(number_format($stat->count)); ?> sertifikat</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-ui-blue"><?php echo e(number_format($stat->count)); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">Belum ada data sertifikat.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 grid md:grid-cols-3 gap-6">
    <a href="<?php echo e(route('admin.events.create')); ?>" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <h4 class="font-semibold text-lg">Tambah Acara</h4>
                <p class="text-sm text-blue-100">Buat acara baru</p>
            </div>
        </div>
    </a>

    <a href="<?php echo e(route('admin.submissions.index')); ?>" class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h4 class="font-semibold text-lg">Review Pengajuan</h4>
                <p class="text-sm text-yellow-100"><?php echo e(number_format($stats['pending'])); ?> menunggu</p>
            </div>
        </div>
    </a>

    <a href="<?php echo e(route('admin.certificates.create')); ?>" class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="font-semibold text-lg">Tambah Sertifikat</h4>
                <p class="text-sm text-green-100">Input manual</p>
            </div>
        </div>
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>