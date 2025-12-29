<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_logs', function (Blueprint $table) {
            $table->id();

            $table->string('nama');
            $table->string('nomor_hp');
            $table->string('client_id')->nullable();        // contoh: bakorwil_1, bakorwil_2
            $table->string('unit_sentra');                  // Sentra Bakorwil III Malang
            $table->string('judul');                        // Topik curhat
            $table->string('jenis')->default('Konsultasi'); // Konsultasi, Dukungan, Darurat
            $table->text('keluhan');                        // Isi keluhan

            $table->text('pesan_awal')->nullable();         // Format pesan awal ke WA

            // Kolom untuk mengatur urutan auto-reply
            $table->unsignedInteger('step')->default(1);    // Step 1–5

            $table->string('prioritas')->default('Sedang'); // Rendah, Sedang, Tinggi, Darurat

            $table->timestamps();                           // created_at & updated_at

            // (Opsional, tapi bagus untuk performa)
            // $table->index(['nomor_hp', 'client_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_logs');
    }
};
