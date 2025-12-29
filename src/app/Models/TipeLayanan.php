<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeLayanan extends Model
{
    use HasFactory;

    protected $table = 'tipe_layanans';

    protected $fillable = [
        'nama',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function layananLintasSektors()
    {
        return $this->hasMany(LayananLintasSektor::class, 'tipe_layanan_id');
    }

    public function komunitas()
    {
        return $this->hasMany(Komunitas::class, 'tipe_layanan_id');
    }


    public function hotlines()
    {
        return $this->hasMany(Hotline::class, 'tipe_layanan_id');
    }

}
