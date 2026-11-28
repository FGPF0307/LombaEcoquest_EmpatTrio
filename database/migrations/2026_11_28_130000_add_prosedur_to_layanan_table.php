<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // prosedur / alur layanan (form admin sudah punya isiannya, tapi kolomnya belum ada)
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->text('prosedur')->nullable()->after('syarat');
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropColumn('prosedur');
        });
    }
};
