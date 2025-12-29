<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasis';

    protected $fillable = [
        'nama',
        'tipe',
        'status',
    ];

    protected $casts = [
        'tipe' => 'boolean',
        'status' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (! empty($model->nama)) {
                $model->nama = strtoupper(trim($model->nama));
            }

            // 0 = KOTA, 1 = KAB
            if (is_string($model->tipe)) {
                $tipe = strtolower(trim($model->tipe));
                $model->tipe = $tipe === 'kota' ? 0 : 1;
            }
        });
    }

    public function getFormattedNamaAttribute()
    {
        $prefix = ((int) $this->tipe) === 0 ? 'KOTA' : 'KAB.';
        return "{$prefix} {$this->nama}";
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }
}
