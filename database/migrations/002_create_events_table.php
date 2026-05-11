<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('file_upload_id')->unique();
            $table->string('nama_acara_singkat');
            $table->text('nama_acara_lengkap');
            $table->date('tanggal_acara');
            $table->string('lokasi_acara');
            $table->string('skp_acara')->nullable();
            $table->text('informasi_lain')->nullable();
            $table->enum('bahasa', ['Indonesia', 'English'])->default('Indonesia');
            $table->enum('muka_desain', ['1 Muka', '2 Muka'])->default('1 Muka');
            $table->enum('orientasi_kertas', ['Landscape', 'Portrait'])->default('Landscape');
            $table->enum('tipe_aksi', ['Generate', 'Upload'])->default('Generate');
            $table->string('template_depan_path')->nullable();
            $table->string('template_belakang_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['nama_acara_singkat', 'tanggal_acara']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
