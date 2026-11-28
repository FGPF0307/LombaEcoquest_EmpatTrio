<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // aparat desa + data RT/RW
    public function up(): void
    {
        Schema::create('aparat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('tingkat')->default('desa'); // desa/kecamatan
            $table->string('status')->default('definitif'); // definitif/pns/honorer
            $table->char('jenis_kelamin', 1)->default('L');
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('tampil_di_struktur')->default(true);
            $table->timestamps();
        });

        Schema::create('rt_rw', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('rw');
            $table->unsignedTinyInteger('rt');
            $table->string('dusun')->nullable();
            $table->string('nama_ketua')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rt_rw');
        Schema::dropIfExists('aparat');
    }
};
