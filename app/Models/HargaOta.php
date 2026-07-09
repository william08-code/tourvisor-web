<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaOta extends Model
{
    protected $table = 'harga_ota';
    protected $primaryKey = 'id_harga';
    public $timestamps = false;

    protected $fillable = [
        'id_akomodasi',
        'nama_ota',
        'logo_ota',
        'harga',
        'link_booking',
        'tanggal_update',
        'is_active',
    ];

    public function akomodasi()
    {
        return $this->belongsTo(Akomodasi::class, 'id_akomodasi');
    }
}
