<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // potensi wisata & budaya desa
    public function up(): void
    {
        Schema::create('potensi', function (Blueprint $table) {
            $table->id();
            $table->string('tipe')->default('wisata'); // wisata/budaya
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('jam_buka')->nullable();
            $table->string('harga_tiket')->nullable();
            $table->string('jadwal_pentas')->nullable();
            $table->string('kontak', 20)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('potensi');
    }
};
