<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nomor_hp',
        'client_id',
        'unit_sentra',
        'judul',
        'jenis',
        'keluhan',
        'pesan_awal',
        'prioritas',
        'step',
    ];
}
