<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas_kesehatans', function (Blueprint $table) {
            $table->id();
            $table->string('id_organisasi')->nullable();
            $table->string('kode_fasilitas')->unique();
            $table->string('nama_fasyankes');
            $table->foreignId('unit_fasilitas_id')->constrained('unit_fasilitas')->cascadeOnDelete();
            $table->foreignId('lokasi_id')->constrained('lokasis')->cascadeOnDelete();
            $table->boolean('status_verifikasi')->default(false);
            $table->timestamps(); // otomatis ada created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas_kesehatans');
    }
};
