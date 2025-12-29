<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komunitas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'lokasi_id',
        'tipe_layanan_id',
        'alamat_kontak',
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function tipeLayanan()
    {
        return $this->belongsTo(TipeLayanan::class);
    }
}
