<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenaga_kesehatan_jiwas', function (Blueprint $table) {
            $table->id();
            $table->string('bio_id')->nullable();
            $table->string('nama_lengkap');

            // Lokasi & Wilayah
            $table->string('kode_prov')->default('35');
            $table->string('nama_prov')->default('JAWA TIMUR');
            $table->string('kode_kab')->nullable();
            $table->string('nama_kab')->nullable();
            $table->string('kode_kec')->nullable();
            $table->string('nama_kec')->nullable();
            $table->string('kode_desa')->nullable();
            $table->string('nama_desa')->nullable();

            // Fasyankes
            $table->unsignedBigInteger('id_fasyankes')->nullable();
            $table->string('kode_fasyankes')->nullable();
            $table->string('kode_fasyankes_baru')->nullable();
            $table->string('nama_fasyankes')->nullable();
            $table->string('tipe_fasyankes')->nullable();
            $table->string('tingkatan_fasyankes')->nullable();
            $table->string('jenis_fasyankes')->nullable();
            $table->unsignedBigInteger('pemilik_fasyankes_id')->nullable();
            $table->string('status_aktif_fasyankes_teks')->default('Aktif');

            // SDMK
            $table->string('id_kategori_sdmk')->default('1');
            $table->string('kategori_sdmk')->default('Tenaga Kesehatan');
            $table->string('id_rumpun_sdmk')->nullable();
            $table->string('rumpun_sdmk')->nullable();
            $table->string('grup_sdmk')->nullable();

            // Jenis & Status
            $table->string('id_jenis')->nullable();
            $table->string('nama_jenis')->nullable();
            $table->string('id_sdmk')->nullable();
            $table->string('nomenklatur')->nullable();
            $table->string('grup_status')->nullable();
            $table->string('status_kepeg')->nullable();
            $table->string('jenis_kelamin')->nullable();

            // Domisili & STR/SIP
            $table->string('domisili_individu')->nullable();
            $table->string('status_str')->nullable();
            $table->string('status_sip')->default('Aktif');
            $table->text('alamat')->nullable();

            // Status Verifikasi
            $table->boolean('status_verifikasi')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenaga_kesehatan_jiwas');
    }
};
