<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoUlasan extends Model
{
    protected $table = 'foto_ulasan';
    protected $primaryKey = 'id_foto_ulasan';
    public $timestamps = false;

    protected $fillable = [
        'id_ulasan',
        'link_foto',
    ];

    public function ulasan()
    {
        return $this->belongsTo(Ulasan::class, 'id_ulasan');
    }
}
