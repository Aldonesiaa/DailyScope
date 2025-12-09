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
        'email',
        'password',
        'role',
        'birthday',
        'gender',
        'news_read',
        'favorites',
        'comments_count',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthday' => 'date',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    public function riwayatLogins()
    {
        return $this->hasMany(RiwayatLogin::class);
    }
}
