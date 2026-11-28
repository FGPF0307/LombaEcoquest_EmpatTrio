<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // kontak penting (nomor darurat, pemerintahan, dsb.)
    public function up(): void
    {
        Schema::create('kontak_penting', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->default('pemerintahan');
            $table->string('nomor', 20);
            $table->string('keterangan')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_penting');
    }
};
