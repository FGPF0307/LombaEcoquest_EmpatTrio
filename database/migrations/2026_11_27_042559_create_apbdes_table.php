<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // APBDes, rincian pendapatan/belanja, proyek & progres
    public function up(): void
    {
        Schema::create('apbdes', function (Blueprint $table) {
            $table->id();
            $table->year('tahun')->unique();
            $table->unsignedBigInteger('pembiayaan_penerimaan')->default(0);
            $table->unsignedBigInteger('pembiayaan_pengeluaran')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('apbdes_rincian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apbdes_id')->constrained('apbdes')->cascadeOnDelete();
            $table->string('jenis')->default('pendapatan'); // pendapatan/belanja
            $table->string('uraian');
            $table->unsignedBigInteger('anggaran');
            $table->unsignedBigInteger('realisasi')->default(0);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apbdes_id')->nullable()->nullOnDelete()->constrained('apbdes');
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('bidang')->default('pembangunan');
            $table->text('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('sumber_dana')->default('dana_desa');
            $table->unsignedBigInteger('anggaran');
            $table->unsignedBigInteger('realisasi')->default(0);
            $table->string('pelaksana')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('status')->default('direncanakan');
            $table->unsignedTinyInteger('progres')->default(0);
            $table->timestamps();
        });

        Schema::create('proyek_progres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedTinyInteger('persen');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyek_progres');
        Schema::dropIfExists('proyek');
        Schema::dropIfExists('apbdes_rincian');
        Schema::dropIfExists('apbdes');
    }
};
