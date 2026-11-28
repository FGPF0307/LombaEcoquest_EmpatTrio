<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // UMKM desa + produk yang dijual
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('slug')->unique();
            $table->string('pemilik');
            $table->string('kategori')->default('makanan');
            $table->string('no_wa', 20);
            $table->string('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->cascadeOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->unsignedInteger('harga');
            $table->string('satuan', 30)->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_tersedia')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
        Schema::dropIfExists('umkm');
    }
};
