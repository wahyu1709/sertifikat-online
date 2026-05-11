<?php $__env->startSection('title', 'Ajukan Sertifikat - FIK UI'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="<?php echo e(route('home')); ?>" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Form Pengajuan Sertifikat</h1>
        <p class="text-gray-200 mt-2">Lengkapi data dan unggah dokumen yang diperlukan</p>
    </div>
</div>

<main class="max-w-5xl mx-auto px-4 py-12">
    <?php if($errors->any()): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-4 rounded-xl">
            <h3 class="font-semibold mb-2">⚠️ Terdapat kesalahan:</h3>
            <ul class="list-disc list-inside space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('public.submission.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
        <?php echo csrf_field(); ?>

        <!-- Section 1: Identitas Pengusul -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-heading font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-10 h-10 bg-ui-blue text-white rounded-lg flex items-center justify-center mr-3 text-sm font-bold">1</span>
                Identitas Pengusul
            </h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" name="nama_pengusul" required value="<?php echo e(old('nama_pengusul')); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email_pengusul" required value="<?php echo e(old('email_pengusul')); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor HP *</label>
                    <input type="text" name="no_hp_pengusul" required value="<?php echo e(old('no_hp_pengusul')); ?>" placeholder="0812-3456-7890"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                </div>
            </div>
        </div>

        <!-- Section 2: Informasi Kegiatan -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-heading font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-10 h-10 bg-ui-blue text-white rounded-lg flex items-center justify-center mr-3 text-sm font-bold">2</span>
                Informasi Kegiatan
            </h2>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kegiatan (Lengkap) *</label>
                    <textarea name="nama_kegiatan_lengkap" required rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent" 
                              placeholder="Ketikkan Nama Kegiatan secara Lengkap (seperti tertulis didesain sertifikat)"><?php echo e(old('nama_kegiatan_lengkap')); ?></textarea>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kegiatan *</label>
                        <input type="text" name="lokasi_kegiatan" required value="<?php echo e(old('lokasi_kegiatan')); ?>"
                               placeholder="Ketikkan Lokasi Kegiatan"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">
                            contoh isian:<br>
                            • <strong>Online</strong>, atau<br>
                            • <strong>Offline</strong> (nama tempat diadakannya kegiatan)
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kegiatan *</label>
                        <input type="date" name="tanggal_kegiatan" required value="<?php echo e(old('tanggal_kegiatan')); ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                    </div>
                </div>

                <!-- Punya SKP PPNI Toggle -->
                <div class="border-t pt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Punya SKP PPNI ?</label>
                    <div class="flex items-center space-x-4 mb-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="punya_skp" value="1" <?php echo e(old('punya_skp') == '1' ? 'checked' : ''); ?> 
                                   onchange="toggleSkpFields(true)" 
                                   class="w-5 h-5 text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-green-600 font-semibold">Yes ✓</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="punya_skp" value="0" <?php echo e(old('punya_skp') === '0' || old('punya_skp') === '' ? 'checked' : ''); ?> 
                                   onchange="toggleSkpFields(false)" 
                                   class="w-5 h-5 text-red-600 focus:ring-red-500">
                            <span class="ml-2 text-red-600 font-semibold">No ✗</span>
                        </label>
                    </div>

                    <!-- SKP Fields (Hidden by default) -->
                    <div id="skpFields" class="hidden space-y-6 pl-4 border-l-4 border-green-500">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor SKP Kegiatan</label>
                            <input type="text" name="nomor_skp_kegiatan" value="<?php echo e(old('nomor_skp_kegiatan')); ?>"
                                   placeholder="Ketikkan No. Surat dari PPNI terkait SKP"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">
                                <strong>Note:</strong><br>
                                <em>* Biasanya satu No. SKP untuk satu kegiatan</em>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Poin SKP Kegiatan</label>
                            <textarea name="poin_skp_kegiatan" rows="4"
                                      placeholder="Ketikkan Poin-poin SKP untuk Kegiatan (yang didapat dari PPNI)"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"><?php echo e(old('poin_skp_kegiatan')); ?></textarea>
                            <p class="text-xs text-gray-500 mt-1">
                                <strong>contoh isian:</strong><br>
                                <em>Peserta: 5 SKP<br>
                                Narasumber: 5 SKP<br>
                                Panitia/Moderator: 4 SKP</em>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Upload Dokumen -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-heading font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-10 h-10 bg-ui-blue text-white rounded-lg flex items-center justify-center mr-3 text-sm font-bold">3</span>
                Upload Dokumen
            </h2>
            <div class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa Sertifikat *</label>
                        <select name="language_id" id="language_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                            <?php $__currentLoopData = $languages ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($lang->id); ?>"><?php echo e($lang->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Muka Desain *</label>
                        <div class="flex items-center space-x-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="muka_desain" value="1 Muka" <?php echo e(old('muka_desain', '1 Muka') === '1 Muka' ? 'checked' : ''); ?> 
                                       onchange="toggleMukaDua(false)" 
                                       class="w-5 h-5 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-red-600 font-semibold">1 Muka ✗</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="muka_desain" value="2 Muka" <?php echo e(old('muka_desain') === '2 Muka' ? 'checked' : ''); ?> 
                                       onchange="toggleMukaDua(true)" 
                                       class="w-5 h-5 text-green-600 focus:ring-green-500">
                                <span class="ml-2 text-green-600 font-semibold">2 Muka ✓</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Upload Desain Depan (Always shown) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Desain (Muka 1 / Depan) *</label>
                    <div class="flex items-center justify-between p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-ui-blue transition">
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-1">PNG or PSD only</p>
                            <p class="text-xs text-red-600">
                                <strong>Unggahhlah Desain Sertifikat yang sudah diedit di Template nya</strong><br>
                                <em>Save hasil desain tersebut kedalam format PNG dan unggah disini</em>
                            </p>
                        </div>
                        <input type="file" name="desain_depan" required accept="image/png,.psd" 
                               class="px-4 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark cursor-pointer">
                    </div>
                </div>

                <!-- Upload Desain Belakang (Only when 2 Muka selected) -->
                <div id="mukaDuaField" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Desain (Muka 2 / Belakang) *</label>
                    <div class="flex items-center justify-between p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-ui-blue transition">
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-1">DOCX, PPTX, XLSX, JPG, JPEG, PNG only</p>
                            <p class="text-xs text-red-600">
                                <strong>Unggahlah informasi yang ingin ditampilkan dibelakang Sertifikat</strong><br>
                                <em>Pastikan informasi yang dimasukkan yang penting saja</em>
                            </p>
                        </div>
                        <input type="file" name="desain_belakang" accept="image/png,image/jpeg,.docx,.pptx,.xlsx,.jpg,.jpeg" 
                               class="px-4 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark cursor-pointer">
                    </div>
                </div>

                <!-- Upload Data Penerima -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Data Penerima *</label>
                    <div class="flex items-center justify-between p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-ui-blue transition">
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-1">XLS or XLSX only</p>
                            <p class="text-xs text-red-600">
                                <strong>Unggahhlah file yang berisi data penerima sertifikat.</strong><br>
                                <em>File harus sudah diisi menurut template yang disediakan.</em>
                            </p>
                        </div>
                        <input type="file" name="data_penerima" required accept=".xlsx,.xls" 
                               class="px-4 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark cursor-pointer">
                    </div>
                </div>

                <!-- Upload Surat-surat -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Surat Permohonan *</label>
                        <input type="file" name="surat_permohonan" required accept=".pdf"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <p class="text-xs text-gray-500 mt-1">PDF only, Max 5MB</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Surat Informasi Kegiatan *</label>
                        <input type="file" name="surat_informasi_kegiatan" required accept=".pdf"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <p class="text-xs text-gray-500 mt-1">PDF only, Max 5MB</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end space-x-4">
            <a href="<?php echo e(route('home')); ?>" class="px-8 py-4 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 font-semibold">Batal</a>
            <button type="submit" class="px-8 py-4 bg-ui-blue text-white rounded-xl hover:bg-ui-dark font-semibold shadow-lg">
                Kirim Pengajuan
            </button>
        </div>
    </form>
</main>

<?php $__env->startPush('scripts'); ?>
<script>
// Toggle SKP PPNI Fields
function toggleSkpFields(show) {
    const skpFields = document.getElementById('skpFields');
    const nomorSkpInput = document.querySelector('input[name="nomor_skp_kegiatan"]');
    const poinSkpInput = document.querySelector('input[name="poin_skp_kegiatan"]');
    
    if (show) {
        skpFields.classList.remove('hidden');
    } else {
        skpFields.classList.add('hidden');
        // Clear values when hiding
        nomorSkpInput.value = '';
        poinSkpInput.value = '';
    }
}

// Toggle Muka 2 (Desain Belakang) Upload Field
function toggleMukaDua(isDuaMuka) {
    const mukaDuaField = document.getElementById('mukaDuaField');
    const desainBelakangInput = document.querySelector('input[name="desain_belakang"]');
    
    if (isDuaMuka) {
        mukaDuaField.classList.remove('hidden');
        // Make required when showing
        desainBelakangInput.setAttribute('required', 'required');
    } else {
        mukaDuaField.classList.add('hidden');
        // Remove required when hiding
        desainBelakangInput.removeAttribute('required');
        // Clear value
        desainBelakangInput.value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize SKP toggle
    const checkedSkpRadio = document.querySelector('input[name="punya_skp"]:checked');
    if (checkedSkpRadio && checkedSkpRadio.value === '1') {
        toggleSkpFields(true);
    }
    
    // Initialize Muka Desain toggle
    const checkedMukaRadio = document.querySelector('input[name="muka_desain"]:checked');
    if (checkedMukaRadio && checkedMukaRadio.value === '2 Muka') {
        toggleMukaDua(true);
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/public/submission/create.blade.php ENDPATH**/ ?>