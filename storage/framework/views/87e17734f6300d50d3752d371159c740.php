<?php $__env->startSection('title', 'Beranda - Sertifikat Online FIK UI'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="bg-gradient-to-br from-ui-blue to-ui-dark text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="flex items-center justify-center space-x-4 mb-8">
            <div class="w-20 h-20 bg-ui-yellow rounded-2xl flex items-center justify-center">
                <span class="text-ui-blue font-bold text-4xl">FIK</span>
            </div>
            <div class="text-left">
                <h1 class="text-4xl md:text-5xl font-heading font-bold">Sertifikat Online FIK UI</h1>
                <p class="text-xl text-gray-200 mt-2">Fakultas Ilmu Keperawatan - Universitas Indonesia</p>
            </div>
        </div>
        <p class="text-xl text-gray-200 mb-8 max-w-3xl mx-auto">
            Sistem manajemen sertifikat online untuk pengajuan, pencarian, dan verifikasi sertifikat FIK UI.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo e(route('public.submission.create')); ?>" 
               class="bg-ui-yellow text-ui-blue px-8 py-4 rounded-xl font-semibold hover:bg-yellow-400 transition shadow-lg text-lg">
                Ajukan Sertifikat Sekarang
            </a>
            <a href="<?php echo e(route('public.verify.index')); ?>" 
               class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition text-lg">
                Verifikasi Sertifikat
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center p-8 bg-gray-50 rounded-2xl">
                <div class="text-5xl font-bold text-ui-blue mb-2"><?php echo e(number_format($stats['total_issued'] ?? 0)); ?></div>
                <div class="text-gray-600 text-lg">Sertifikat Diterbitkan</div>
            </div>
            <div class="text-center p-8 bg-gray-50 rounded-2xl">
                <div class="text-5xl font-bold text-ui-blue mb-2"><?php echo e(number_format($stats['total_events'] ?? 0)); ?></div>
                <div class="text-gray-600 text-lg">Total Acara</div>
            </div>
            <div class="text-center p-8 bg-gray-50 rounded-2xl">
                <div class="text-5xl font-bold text-ui-blue mb-2"><?php echo e(number_format($stats['total_submissions'] ?? 0)); ?></div>
                <div class="text-gray-600 text-lg">Pengajuan Masuk</div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-heading font-bold text-center text-gray-900 mb-12">Layanan Kami</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Service 1 -->
            <a href="<?php echo e(route('public.submission.create')); ?>" class="group block">
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition group-hover:-translate-y-2">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Ajukan Sertifikat</h3>
                    <p class="text-gray-600">Ajukan permohonan sertifikat dengan mudah melalui form online kami.</p>
                </div>
            </a>

            <!-- Service 2 -->
            <a href="<?php echo e(route('public.search.index')); ?>" class="group block">
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition group-hover:-translate-y-2">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Cari Sertifikat</h3>
                    <p class="text-gray-600">Temukan sertifikat yang telah diterbitkan berdasarkan nomor atau nama.</p>
                </div>
            </a>

            <!-- Service 3 -->
            <a href="<?php echo e(route('public.verify.index')); ?>" class="group block">
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition group-hover:-translate-y-2">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Cek Validitas</h3>
                    <p class="text-gray-600">Verifikasi keaslian sertifikat melalui QR Code atau nomor sertifikat.</p>
                </div>
            </a>

            <!-- Service 4 -->
            <a href="<?php echo e(route('public.status.index')); ?>" class="group block">
                <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition group-hover:-translate-y-2">
                    <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Status Pengajuan</h3>
                    <p class="text-gray-600">Pantau status pengajuan sertifikat Anda secara real-time.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-ui-blue rounded-3xl p-8 md:p-12 text-white">
            <div class="md:flex items-center justify-between">
                <div class="md:flex-1">
                    <h3 class="text-2xl font-heading font-bold mb-4">Template & Dokumen Pendukung</h3>
                    <p class="text-gray-200 mb-6">
                        Unduh template desain, database, dan surat permohonan sertifikat di laman Nursing UI.
                    </p>
                    <a href="https://nursing.ui.ac.id/permohonan-sertifikat-online-fik-ui/" target="_blank" 
                       class="inline-block bg-ui-yellow text-ui-blue px-6 py-3 rounded-xl font-semibold hover:bg-yellow-400 transition">
                        Kunjungi Nursing UI
                    </a>
                </div>
                <div class="mt-8 md:mt-0 md:ml-8">
                    <div class="w-32 h-32 bg-ui-yellow/20 rounded-2xl flex items-center justify-center">
                        <svg class="w-16 h-16 text-ui-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/public/home.blade.php ENDPATH**/ ?>