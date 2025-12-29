<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class FasilitasKesehatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_organisasi',
        'kode_fasilitas',
        'nama_fasyankes',
        'unit_fasilitas_id',
        'lokasi_id',
        'status_verifikasi',
    ];

    protected $casts = [
        'status_verifikasi' => 'boolean',
    ];

    // Relasi ke tabel unit fasilitas
    public function unitFasilitas()
    {
        return $this->belongsTo(UnitFasilitas::class);
    }

    // Relasi ke tabel lokasi
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    // Getter custom untuk lokasi dengan format “Kota/Kab. Nama, Jawa Timur”
    public function getFormattedLokasiAttribute(): string
    {
        if (!$this->lokasi) {
            return '-';
        }

        $tipe = $this->lokasi->tipe == 0 ? 'Kota' : 'Kab.';
        return "{$tipe} {$this->lokasi->nama}, Jawa Timur";
    }

    // Getter custom untuk “Terakhir Update”
    public function getTerakhirUpdateAttribute(): string
    {
        return Carbon::parse($this->updated_at)->format('d/m/Y H.i');
    }
}
