<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // pengaduan masyarakat + tanggapan admin (tiket ADU-YYMMDD-NNNN)
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 20)->unique();
            $table->foreignId('proyek_id')->nullable()->nullOnDelete()->constrained('proyek');
            $table->string('nama');
            $table->string('no_hp', 20);
            $table->string('email')->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->string('kategori')->default('lainnya');
            $table->string('judul');
            $table->text('isi');
            $table->string('lokasi')->nullable();
            $table->string('status')->default('diterima');
            $table->timestamps();
        });

        Schema::create('pengaduan_tanggapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduan')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->nullOnDelete()->constrained();
            $table->text('isi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan_tanggapan');
        Schema::dropIfExists('pengaduan');
    }
};
