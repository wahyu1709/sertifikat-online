

<?php $__env->startSection('title', 'Hasil Pencarian - FIK UI'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?php echo e(route('public.search.index')); ?>" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Hasil Pencarian Sertifikat</h1>
        <p class="text-gray-200 mt-2">Menampilkan hasil untuk: "<?php echo e($query ?? ''); ?>"</p>
    </div>
</div>

<main class="max-w-7xl mx-auto px-4 py-12">
    <?php if($certificates->count() > 0): ?>
        <div class="mb-6">
            <p class="text-gray-600">Ditemukan <strong><?php echo e($certificates->total()); ?></strong> sertifikat</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900"><?php echo e($cert->nama_peserta); ?></h3>
                                <p class="text-sm text-gray-500"><?php echo e($cert->participantRole->name ?? 'Peserta'); ?></p>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                Terverifikasi
                            </span>
                        </div>

                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                                <span>No: <strong><?php echo e($cert->no_sertifikat); ?></strong></span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span><?php echo e($cert->event->nama_acara_singkat ?? '-'); ?></span>
                            </div>
                            <?php if($cert->event): ?>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span><?php echo e(\Carbon\Carbon::parse($cert->event->tanggal_acara)->format('d M Y')); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if($cert->institusi_peserta): ?>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span><?php echo e($cert->institusi_peserta); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if($cert->skp_poin_peserta && $cert->skp_poin_peserta > 0): ?>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-ui-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                    </svg>
                                    <span><?php echo e($cert->skp_poin_peserta); ?> SKP</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <a href="<?php echo e(route('public.search.show', $cert)); ?>" 
                           class="mt-4 block w-full text-center px-4 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <?php echo e($certificates->appends(['query' => $query ?? ''])->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-12">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Sertifikat Tidak Ditemukan</h3>
            <p class="text-gray-600 mb-6">Tidak ada sertifikat yang cocok dengan pencarian Anda.</p>
            <a href="<?php echo e(route('public.search.index')); ?>" class="inline-block px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">
                Cari Lagi
            </a>
        </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/public/search/results.blade.php ENDPATH**/ ?>