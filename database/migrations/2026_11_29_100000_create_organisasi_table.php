<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // organisasi / lembaga kemasyarakatan desa (PKK, Karang Taruna, LPM, dll.)
    public function up(): void
    {
        Schema::create('organisasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('singkatan', 30)->nullable();
            $table->string('jenis', 50)->default('kemasyarakatan'); // pemerintahan/kemasyarakatan/pemuda/perempuan/keagamaan/ekonomi/keamanan
            $table->string('ketua')->nullable();
            $table->unsignedInteger('jumlah_anggota')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('kegiatan_rutin')->nullable();   // ringkasan kegiatan rutin organisasi
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisasi');
    }
};
