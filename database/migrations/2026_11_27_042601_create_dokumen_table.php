<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // dokumen resmi desa yang bisa diunduh publik
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori')->default('peraturan');
            $table->string('nomor')->nullable();
            $table->year('tahun')->nullable();
            $table->string('path_file');
            $table->unsignedInteger('unduhan')->default(0);
            $table->boolean('is_publik')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};
