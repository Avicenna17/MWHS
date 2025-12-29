<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LayananLintasSektor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'pemilik_id',
        'lokasi_id',
        'tipe_layanan_id',
        'alamat_kontak',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function tipeLayanan()
    {
        return $this->belongsTo(TipeLayanan::class);
    }

    public function getNamaKabKotaAttribute(): string
    {
        if (!$this->lokasi) return '-';
        $prefix = $this->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
        return $prefix . $this->lokasi->nama;
    }
}
