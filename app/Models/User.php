<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Panel;
use Filament\Models\Contracts\FilamentUser;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens;
    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'tentang',
        'google_id',
        'avatar',
        'avatar_local',
        'tanggal_daftar',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'id_user');
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'id_user');
    }

    public function getAvatarAttribute()
    {
        if ($this->avatar_local) {
            return asset('storage/' . $this->avatar_local);
        }

        return $this->avatar_google ?? asset('assets/avatar-placeholder.png');
    }

    public function getNameAttribute(): string
    {
        return $this->nama ?? $this->email;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    public function getFilamentName(): string
    {
        return $this->nama ?? $this->email;
    }
}
