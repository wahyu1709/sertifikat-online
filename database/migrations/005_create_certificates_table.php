<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('no_sertifikat')->unique();
            $table->string('nama_peserta');
            $table->string('institusi_peserta')->nullable();
            $table->integer('skp_poin_peserta')->default(0);
            $table->foreignId('participant_role_id')->constrained('participant_roles');
            $table->string('detail_kepesertaan')->nullable();
            $table->foreignId('event_id')->constrained('events');
            $table->foreignId('submission_id')->nullable()->constrained('submissions');
            $table->string('sertifikat_file_path')->nullable(); // Final uploaded certificate
            $table->string('qr_code_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_verified')->default(true);
            $table->timestamps();
            
            // Indexes for search
            $table->index(['no_sertifikat', 'nama_peserta', 'is_published']);
            $table->index(['event_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
