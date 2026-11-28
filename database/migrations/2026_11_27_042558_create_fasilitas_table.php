<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // fasilitas umum desa (pemerintahan, kesehatan, ibadah, dsb.)
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->default('umum'); // pemerintahan/keamanan/kesehatan/ibadah/umum
            $table->string('jenis');
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('kondisi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('jam_operasional')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
