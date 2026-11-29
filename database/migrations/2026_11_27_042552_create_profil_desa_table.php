<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // pengaturan_desa (1 baris saja), batas_wilayah, penggunaan_lahan
    public function up(): void
    {
        Schema::create('pengaturan_desa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa')->default('');
            $table->string('kecamatan')->default('');
            $table->string('kabupaten')->default('');
            $table->string('provinsi')->default('');
            $table->string('alamat_kantor')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('jam_layanan')->nullable();
            $table->string('tagline')->nullable();
            $table->string('deskripsi_singkat')->nullable();
            $table->longText('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('nama_kades')->nullable();
            $table->string('foto_kades')->nullable();
            $table->text('sambutan_kades')->nullable();
            $table->decimal('luas_wilayah', 10, 2)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();
            $table->timestamps();
        });

        Schema::create('batas_wilayah', function (Blueprint $table) {
            $table->id();
            $table->string('arah'); // utara/timur/selatan/barat
            $table->string('berbatasan_dengan');
            $table->timestamps();
        });

        Schema::create('penggunaan_lahan', function (Blueprint $table) {
            $table->id();
            $table->string('jenis');
            $table->decimal('luas_ha', 10, 2);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_lahan');
        Schema::dropIfExists('batas_wilayah');
        Schema::dropIfExists('pengaturan_desa');
    }
};
