<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // tahun pelaksanaan proyek (ditampilkan di halaman publik)
    public function up(): void
    {
        Schema::table('proyek', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->nullable()->after('tanggal_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('proyek', function (Blueprint $table) {
            $table->dropColumn('tahun');
        });
    }
};
