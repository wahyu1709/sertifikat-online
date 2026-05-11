<?php $__env->startSection('title', 'Pengajuan Berhasil - FIK UI'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="text-3xl font-heading font-bold text-gray-900 mb-4">Pengajuan Berhasil!</h1>
            <p class="text-gray-600 mb-6">
                Pengajuan sertifikat Anda telah berhasil dikirim dan sedang dalam proses verifikasi.
            </p>

            <div class="bg-ui-blue/5 rounded-xl p-6 mb-6">
                <p class="text-sm text-gray-600 mb-2">Nomor Pengajuan Anda</p>
                <p class="text-2xl font-mono font-bold text-ui-blue"><?php echo e($submission->form_number); ?></p>
            </div>

            <div class="space-y-3">
                <a href="<?php echo e(route('public.status.index')); ?>" 
                   class="block w-full bg-ui-blue text-white px-6 py-3 rounded-xl font-semibold hover:bg-ui-dark transition">
                    Cek Status Pengajuan
                </a>
                <a href="<?php echo e(route('home')); ?>" 
                   class="block w-full border-2 border-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">
                    Kembali ke Beranda
                </a>
            </div>

            <p class="text-sm text-gray-500 mt-6">
                Simpan nomor pengajuan untuk melacak status sertifikat Anda.
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/public/submission/success.blade.php ENDPATH**/ ?>