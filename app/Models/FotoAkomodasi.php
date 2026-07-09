<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoAkomodasi extends Model
{
    protected $table = 'foto_akomodasi';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_akomodasi',
        'filename',
    ];

    public function akomodasi()
    {
        return $this->belongsTo(Akomodasi::class, 'id_akomodasi');
    }
}
