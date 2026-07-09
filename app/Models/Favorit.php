<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    protected $table = 'favorit';
    protected $primaryKey = 'id_favorit';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_akomodasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function akomodasi()
    {
        return $this->belongsTo(Akomodasi::class, 'id_akomodasi');
    }
}
