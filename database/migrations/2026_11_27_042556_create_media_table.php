<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // tabel polimorfik untuk semua foto/video di situs
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('model'); // model_type + model_id
            $table->string('path');
            $table->string('caption')->nullable();
            $table->string('kategori_galeri')->nullable(); // kegiatan/wisata/budaya/umkm/pembangunan/alam
            $table->boolean('is_galeri')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->string('koleksi')->nullable(); // hero/profil/thumbnail/dsb.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
