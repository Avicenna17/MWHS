<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komunitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('lokasi_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tipe_layanan_id')->constrained()->cascadeOnDelete();
            $table->text('alamat_kontak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komunitas');
    }
};
