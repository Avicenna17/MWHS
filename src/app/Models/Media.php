<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'tipe',
        'url',
        'thumbnail_url',
        'deskripsi',
        'terbit',
        'publik',
    ];

    protected $casts = [
        'terbit' => 'datetime',
        'publik' => 'boolean',
    ];
}
