<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $primaryKey = 'id_fasilitas';
    public $timestamps = false;

    protected $fillable = [
        'nama_fasilitas',
        'icon',
        'kategori',
    ];

    public function akomodasi()
    {
        return $this->belongsToMany(
            Akomodasi::class,
            'akomodasi_fasilitas',
            'id_fasilitas',
            'id_akomodasi'
        );
    }
}
