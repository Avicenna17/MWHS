<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artikel extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'penulis',
        'terbit',
        'publik',
    ];

    protected $casts = [
        'publik' => 'boolean',
        'terbit' => 'datetime',
    ];

    /**
     * Event model untuk auto-generate slug saat judul berubah.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($artikel) {
            if (empty($artikel->slug)) {
                $artikel->slug = Str::slug($artikel->judul);
            }
        });

        static::updating(function ($artikel) {
            if (empty($artikel->slug)) {
                $artikel->slug = Str::slug($artikel->judul);
            }
        });
    }

    /**
     * Accessor untuk format tanggal terbit agar konsisten (DD/MM/YYYY HH:mm)
     */
    public function getFormattedTerbitAttribute()
    {
        return $this->terbit ? $this->terbit->format('d/m/Y H:i') : null;
    }
}
