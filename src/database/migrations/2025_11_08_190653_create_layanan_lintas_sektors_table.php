<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_lintas_sektors', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('pemilik_id')->constrained('pemiliks')->onDelete('cascade');
            $table->foreignId('lokasi_id')->constrained('lokasis')->onDelete('cascade');
            $table->foreignId('tipe_layanan_id')->constrained('tipe_layanans')->onDelete('cascade');
            $table->string('alamat_kontak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_lintas_sektors');
    }
};
