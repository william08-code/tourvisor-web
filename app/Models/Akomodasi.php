<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Akomodasi extends Model
{
    protected $table = 'akomodasi';
    protected $primaryKey = 'id_akomodasi';

    protected $fillable = [
        'nama_akomodasi',
        'slug',
        'jenis',
        'id_destinasi',
        'deskripsi',
        'alamat',
        'link_maps',
        'slug',
    ];

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    // Foto akomodasi
    public function foto()
    {
        return $this->hasMany(FotoAkomodasi::class, 'id_akomodasi');
    }

    // Ulasan
    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_akomodasi', 'id_akomodasi')
            ->orderBy('tanggal_ulasan', 'desc');
    }

    // Harga OTA (frontend)
    public function hargaOta()
    {
        return $this->hasMany(HargaOta::class, 'id_akomodasi')
            ->where('is_active', true);
    }

    // Harga OTA (admin view)
    public function hargaOtaAll()
    {
        return $this->hasMany(HargaOta::class, 'id_akomodasi');
    }

    // Fasilitas (many to many)
    public function fasilitas()
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'akomodasi_fasilitas',
            'id_akomodasi',
            'id_fasilitas'
        );
    }

    // Destinasi
    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'id_destinasi');
    }

    // Favorite
    public function favorites()
    {
        return $this->hasMany(Favorit::class, 'id_akomodasi');
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()
            ->where('id_user', $userId)
            ->exists();
    }

    // Auto Create Slug
    protected static function booted()
    {
        static::creating(function ($akomodasi) {
            if (empty($akomodasi->slug)) {
                $akomodasi->slug = Str::slug($akomodasi->nama_akomodasi);
            }
        });
    }
}
