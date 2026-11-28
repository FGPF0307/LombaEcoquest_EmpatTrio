<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // data statistik desa (kependudukan, ekonomi, dsb.) — dipakai halaman infografis
    public function up(): void
    {
        Schema::create('statistik', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 30);
            $table->string('kelompok', 40);
            $table->string('label', 100);
            $table->string('kolom', 30)->default(''); // NOT NULL per spec
            $table->decimal('nilai', 15, 2);
            $table->string('satuan', 20)->nullable();
            $table->year('tahun');
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
            $table->unique(
                ['kategori', 'kelompok', 'label', 'kolom', 'tahun'],
                'statistik_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistik');
    }
};
