<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('tipe', ['Gambar', 'Video', 'Infografis']);
            $table->longText('url'); // ✅ Hapus ->change()
            $table->longText('thumbnail_url')->nullable(); // ✅ Hapus ->change()
            $table->text('deskripsi')->nullable();
            $table->timestamp('terbit')->nullable();
            $table->boolean('publik')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
