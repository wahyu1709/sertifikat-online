<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('file_upload_id')->unique(); // Auto-generated prefix code
            $table->string('form_number')->unique(); // FPS2026-007
            $table->string('nama_pengusul');
            $table->string('email_pengusul');
            $table->string('no_hp_pengusul');
            $table->text('nama_kegiatan_lengkap');
            $table->string('lokasi_kegiatan');
            $table->date('tanggal_kegiatan');
            $table->string('nomor_skp_kegiatan')->nullable();
            $table->integer('poin_skp_kegiatan')->default(0);
            $table->foreignId('language_id')->constrained('languages');
            $table->enum('muka_desain', ['1 Muka', '2 Muka'])->default('1 Muka');
            
            // File uploads
            $table->string('desain_depan_path')->nullable();
            $table->string('desain_belakang_path')->nullable();
            $table->string('data_penerima_path')->nullable(); // Excel file
            $table->string('surat_permohonan_path')->nullable();
            $table->string('surat_informasi_kegiatan_path')->nullable();
            
            // Admin processing fields
            $table->foreignId('event_id')->nullable()->constrained('events');
            $table->enum('status', ['BARU', 'PENGECEKAN BERKAS', 'PERLU REVISI', 'PROSES', 'SELESAI'])->default('BARU');
            $table->boolean('tampil_frontend')->default(false);
            $table->text('informasi')->nullable();
            $table->boolean('acc_pimpinan')->default(false);
            $table->string('bukti_persetujuan_pimpinan_path')->nullable();
            $table->string('data_penerima_dengan_nomor_path')->nullable(); // Excel with cert numbers
            
            // Metadata
            $table->string('created_by_ip')->nullable();
            $table->string('created_by_device')->nullable();
            $table->text('created_by_useragent')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['form_number', 'status']);
            $table->index(['email_pengusul', 'status']);
            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
