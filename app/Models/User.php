<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'jabatan',
        'tgl_lahir',
        'alamat',
        'no_hp',
        'foto_profil',
        'role'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }

    public function bestStaff()
    {
        return $this->hasMany(BestStaff::class);
    }

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }
}
