<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotline extends Model
{
    protected $fillable = [
        'nama',
        'lokasi_id',
        'provider_id',
        'nomor',
        'tipe_layanan_id',
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function provider()
    {
        return $this->belongsTo(FasilitasKesehatan::class, 'provider_id');
    }

    public function tipeLayanan()
    {
        return $this->belongsTo(TipeLayanan::class);
    }
}
