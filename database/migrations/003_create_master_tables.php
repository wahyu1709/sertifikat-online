<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Indonesia, English
            $table->string('code')->unique(); // id, en
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('participant_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ketua, Sekretaris, Peserta, dll
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('languages');
        Schema::dropIfExists('participant_roles');
    }
};
