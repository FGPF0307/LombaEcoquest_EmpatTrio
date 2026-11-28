<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // artikel berita & pengumuman desa
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->nullOnDelete()->constrained();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori')->default('pengumuman');
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->string('status')->default('draft'); // draft/terbit
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
