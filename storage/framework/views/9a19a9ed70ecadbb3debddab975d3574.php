<?php $__env->startSection('page-title', 'Detail Pengajuan'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <a href="<?php echo e(route('admin.submissions.index')); ?>" class="text-ui-blue hover:text-blue-800">&larr; Kembali</a>
</div>

<!-- Form Utama (Single Form untuk Semua Section) -->
<form action="<?php echo e(route('admin.submissions.update', $submission)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <!-- Section 1: Diisi oleh Pemroses (Hijau) -->
    <div class="bg-white rounded-xl shadow">
        <div class="bg-green-600 text-white px-6 py-4 rounded-t-xl">
            <h2 class="text-xl font-bold">📝 Diisi oleh Pemroses</h2>
        </div>
        <div class="p-6">
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Tampil di Frontend -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tampil di Frontend</label>
                    <select name="tampil_frontend" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="1" <?php echo e($submission->tampil_frontend ? 'selected' : ''); ?>>Yes ✓</option>
                        <option value="0" <?php echo e(!$submission->tampil_frontend ? 'selected' : ''); ?>>No ✗</option>
                    </select>
                </div>

                <!-- Status Pengajuan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pengajuan</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="BARU" <?php echo e($submission->status === 'BARU' ? 'selected' : ''); ?>>BARU</option>
                        <option value="PENGECEKAN BERKAS" <?php echo e($submission->status === 'PENGECEKAN BERKAS' ? 'selected' : ''); ?>>PENGECEKAN BERKAS</option>
                        <option value="PERLU REVISI" <?php echo e($submission->status === 'PERLU REVISI' ? 'selected' : ''); ?>>PERLU REVISI</option>
                        <option value="PROSES" <?php echo e($submission->status === 'PROSES' ? 'selected' : ''); ?>>PROSES</option>
                        <option value="SELESAI" <?php echo e($submission->status === 'SELESAI' ? 'selected' : ''); ?>>SELESAI</option>
                    </select>
                </div>

                <!-- Informasi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Informasi/Notes</label>
                    <textarea name="informasi" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"><?php echo e(old('informasi', $submission->informasi)); ?></textarea>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mt-6">
                <!-- Acc Pimpinan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Acc Pimpinan</label>
                    <select name="acc_pimpinan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="1" <?php echo e($submission->acc_pimpinan ? 'selected' : ''); ?>>Yes ✓</option>
                        <option value="0" <?php echo e(!$submission->acc_pimpinan ? 'selected' : ''); ?>>No ✗</option>
                    </select>
                </div>

                <!-- Unggah Bukti Persetujuan Pimpinan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Bukti Persetujuan Pimpinan (opsional)</label>
                    <?php if($submission->bukti_persetujuan_pimpinan_path): ?>
                        <div class="mb-2 p-3 bg-green-50 rounded-lg border border-green-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">File saat ini:</p>
                                        <p class="text-xs text-gray-500"><?php echo e(basename($submission->bukti_persetujuan_pimpinan_path)); ?></p>
                                    </div>
                                </div>
                                <a href="<?php echo e(asset('storage/' . $submission->bukti_persetujuan_pimpinan_path)); ?>" target="_blank" class="text-green-600 hover:text-green-800 text-sm">
                                    📥 Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="bukti_persetujuan_pimpinan" accept="image/png,image/jpeg,application/pdf"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <p class="text-xs text-red-600 mt-1">⚠️ Hapus file yang lama sebelum upload yang baru</p>
                    <p class="text-xs text-gray-500">JPG, PNG atau PDF only, Max 5MB</p>
                </div>
            </div>

            <!-- Unggah Data Penerima (with No. Sertifikat) -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Data Penerima (with No. Sertifikat)</label>
                <?php if($submission->data_penerima_dengan_nomor_path): ?>
                    <div class="mb-2 p-3 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">File saat ini:</p>
                                    <p class="text-xs text-gray-500"><?php echo e(basename($submission->data_penerima_dengan_nomor_path)); ?></p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="<?php echo e(asset('storage/' . $submission->data_penerima_dengan_nomor_path)); ?>" target="_blank" class="text-green-600 hover:text-green-800 text-sm">
                                    👁️ Preview
                                </a>
                                <a href="<?php echo e(asset('storage/' . $submission->data_penerima_dengan_nomor_path)); ?>" download class="text-green-600 hover:text-green-800 text-sm">
                                    📥 Download
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <input type="file" name="data_penerima_dengan_nomor" accept=".xlsx,.xls"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                <p class="text-xs text-red-600 mt-1">⚠️ Hapus file yang lama sebelum upload yang baru</p>
                <p class="text-xs text-gray-500">📋 Unggahlah file Excel yang sudah berisi No. Sertifikat dari sistem<br>📊 Format: No. Sertifikat, Nama Peserta, Institusi, SKP Poin, dll</p>
            </div>
        </div>
    </div>

    <!-- Section 2: Diisi oleh Pengusul (Orange) -->
    <div class="bg-white rounded-xl shadow">
        <div class="bg-orange-500 text-white px-6 py-4 rounded-t-xl">
            <h2 class="text-xl font-bold">📋 Diisi oleh Pengusul</h2>
        </div>
        <div class="p-6">
            <!-- Identitas Pengusul -->
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pengusul *</label>
                    <input type="text" name="nama_pengusul" value="<?php echo e(old('nama_pengusul', $submission->nama_pengusul)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Pengusul *</label>
                    <input type="email" name="email_pengusul" value="<?php echo e(old('email_pengusul', $submission->email_pengusul)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. HP Pengusul *</label>
                    <input type="text" name="no_hp_pengusul" value="<?php echo e(old('no_hp_pengusul', $submission->no_hp_pengusul)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
            </div>

            <!-- Informasi Kegiatan -->
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kegiatan (Lengkap) *</label>
                    <input type="text" name="nama_kegiatan_lengkap" value="<?php echo e(old('nama_kegiatan_lengkap', $submission->nama_kegiatan_lengkap)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kegiatan *</label>
                    <input type="date" name="tanggal_kegiatan" value="<?php echo e(old('tanggal_kegiatan', $submission->tanggal_kegiatan?->format('Y-m-d'))); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kegiatan *</label>
                    <input type="text" name="lokasi_kegiatan" value="<?php echo e(old('lokasi_kegiatan', $submission->lokasi_kegiatan)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor SKP Kegiatan</label>
                    <input type="text" name="nomor_skp_kegiatan" value="<?php echo e(old('nomor_skp_kegiatan', $submission->nomor_skp_kegiatan)); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Poin SKP Kegiatan</label>
                    <textarea name="poin_skp_kegiatan" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly><?php echo e(old('poin_skp_kegiatan', $submission->poin_skp_kegiatan)); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa Sertifikat *</label>
                    <input type="text" name="language_id" value="<?php echo e($submission->language->name ?? '-'); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Muka Desain *</label>
                <input type="text" name="muka_desain" value="<?php echo e(old('muka_desain', $submission->muka_desain)); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 bg-gray-100" readonly>
            </div>

            <!-- Upload Files -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">File Upload</h3>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <!-- Desain Depan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Desain (Depan)</label>
                        <?php if($submission->desain_depan_path): ?>
                            <div class="mb-2 p-3 bg-orange-50 rounded-lg border border-orange-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">File saat ini:</p>
                                            <p class="text-xs text-gray-500"><?php echo e(basename($submission->desain_depan_path)); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(asset('storage/' . $submission->desain_depan_path)); ?>" target="_blank" class="text-orange-600 hover:text-orange-800 text-sm">
                                            👁️ Preview
                                        </a>
                                        <a href="<?php echo e(asset('storage/' . $submission->desain_depan_path)); ?>" download class="text-orange-600 hover:text-orange-800 text-sm">
                                            📥 Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="desain_depan" accept="image/png,image/jpeg,.psd"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                        <p class="text-xs text-red-600 mt-1">⚠️ Hapus file yang lama sebelum upload yang baru</p>
                        <p class="text-xs text-gray-500">PNG or PSD only, Max 10MB</p>
                    </div>

                    <!-- Data Penerima -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Data Penerima</label>
                        <?php if($submission->data_penerima_path): ?>
                            <div class="mb-2 p-3 bg-orange-50 rounded-lg border border-orange-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">File saat ini:</p>
                                            <p class="text-xs text-gray-500"><?php echo e(basename($submission->data_penerima_path)); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(asset('storage/' . $submission->data_penerima_path)); ?>" target="_blank" class="text-orange-600 hover:text-orange-800 text-sm">
                                            👁️ Preview
                                        </a>
                                        <a href="<?php echo e(asset('storage/' . $submission->data_penerima_path)); ?>" download class="text-orange-600 hover:text-orange-800 text-sm">
                                            📥 Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="data_penerima" accept=".xlsx,.xls"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                        <p class="text-xs text-red-600 mt-1">⚠️ Hapus file yang lama sebelum upload yang baru</p>
                        <p class="text-xs text-gray-500">XLS or XLSX only, Max 10MB</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Surat Permohonan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Surat Permohonan</label>
                        <?php if($submission->surat_permohonan_path): ?>
                            <div class="mb-2 p-3 bg-orange-50 rounded-lg border border-orange-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">File saat ini:</p>
                                            <p class="text-xs text-gray-500"><?php echo e(basename($submission->surat_permohonan_path)); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(asset('storage/' . $submission->surat_permohonan_path)); ?>" target="_blank" class="text-orange-600 hover:text-orange-800 text-sm">
                                            👁️ Preview
                                        </a>
                                        <a href="<?php echo e(asset('storage/' . $submission->surat_permohonan_path)); ?>" download class="text-orange-600 hover:text-orange-800 text-sm">
                                            📥 Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="surat_permohonan" accept=".pdf"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                        <p class="text-xs text-red-600 mt-1">⚠️ Hapus file yang lama sebelum upload yang baru</p>
                        <p class="text-xs text-gray-500">PDF only, Max 5MB</p>
                    </div>

                    <!-- Surat Informasi Kegiatan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Surat Informasi Kegiatan</label>
                        <?php if($submission->surat_informasi_kegiatan_path): ?>
                            <div class="mb-2 p-3 bg-orange-50 rounded-lg border border-orange-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">File saat ini:</p>
                                            <p class="text-xs text-gray-500"><?php echo e(basename($submission->surat_informasi_kegiatan_path)); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(asset('storage/' . $submission->surat_informasi_kegiatan_path)); ?>" target="_blank" class="text-orange-600 hover:text-orange-800 text-sm">
                                            👁️ Preview
                                        </a>
                                        <a href="<?php echo e(asset('storage/' . $submission->surat_informasi_kegiatan_path)); ?>" download class="text-orange-600 hover:text-orange-800 text-sm">
                                            📥 Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="surat_informasi_kegiatan" accept=".pdf"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                        <p class="text-xs text-red-600 mt-1">⚠️ Hapus file yang lama sebelum upload yang baru</p>
                        <p class="text-xs text-gray-500">PDF only, Max 5MB</p>
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            <div class="border-t pt-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Metadata</h3>
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Created At</label>
                        <p class="text-sm text-gray-900"><?php echo e($submission->created_at->format('d M Y, H:i')); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Updated At</label>
                        <p class="text-sm text-gray-900"><?php echo e($submission->updated_at->format('d M Y, H:i')); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Created By IP</label>
                        <p class="text-sm text-gray-900"><?php echo e($submission->created_by_ip ?? '-'); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Created By Device</label>
                        <p class="text-sm text-gray-900"><?php echo e($submission->created_by_device ?? '-'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buttons di Paling Bawah -->
    <div class="flex items-center justify-end space-x-4 pt-6">
        <a href="<?php echo e(route('admin.submissions.index')); ?>" class="px-8 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-semibold">
            Cancel
        </a>
        <button type="submit" class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
            Update
        </button>
    </div>
</form>

<!-- Notify Modal -->
<div id="notifyModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold mb-4">Kirim Notifikasi ke Pengusul</h3>
        <form action="<?php echo e(route('admin.submissions.notification', $submission)); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Channel</label>
                <select name="channel" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="whatsapp">WhatsApp</option>
                    <option value="email">Email</option>
                    <option value="both">Keduanya</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                <textarea name="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Tulis pesan..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('notifyModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">Kirim</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sertifikat-fikui-v2\resources\views/admin/submissions/show.blade.php ENDPATH**/ ?>