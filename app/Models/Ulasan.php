<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Akomodasi;
use App\Models\FotoUlasan;

class Ulasan extends Model
{
    protected $table = 'ulasan';
    protected $primaryKey = 'id_ulasan';
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_user',
        'id_akomodasi',
        'komentar',
        'rating',
        'tanggal_ulasan',
    ];

    protected $casts = [
        'tanggal_ulasan' => 'datetime',
    ];


    public function akomodasi()
    {
        return $this->belongsTo(
            Akomodasi::class,
            'id_akomodasi',
            'id_akomodasi'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function foto()
    {
        return $this->hasMany(FotoUlasan::class, 'id_ulasan', 'id_ulasan');
    }
}
