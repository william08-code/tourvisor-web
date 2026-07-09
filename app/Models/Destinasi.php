<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Destinasi extends Model
{
    protected $table = 'destinasi';
    protected $primaryKey = 'id_destinasi';
    public $timestamps = false;

    protected $fillable = [
        'desa',
        'deskripsi',
        'hero_image',
        'slug',
    ];

    public function akomodasi()
    {
        return $this->hasMany(Akomodasi::class, 'id_destinasi');
    }

    protected static function booted()
    {
        static::creating(function ($destinasi) {
            if (empty($destinasi->slug)) {
                $destinasi->slug = Str::slug($destinasi->desa);
            }
        });

        static::updating(function ($destinasi) {
            if ($destinasi->isDirty('desa')) {
                $destinasi->slug = Str::slug($destinasi->desa);
            }
        });
    }
}
