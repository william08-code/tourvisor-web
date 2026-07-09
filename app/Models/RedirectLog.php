<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedirectLog extends Model
{
    protected $table = 'redirect_logs';

    protected $primaryKey = 'id_record';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tracking_id',
        'id_akomodasi',
        'nama_ota',
        'created_at',
        'ip_address',
        'user_agent',
    ];
}
