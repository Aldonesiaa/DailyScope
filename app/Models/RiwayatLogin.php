<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatLogin extends Model
{
    use HasFactory;

    protected $table = 'riwayat_logins';

    protected $fillable = ['user_id', 'login_at', 'ip_address', 'user_agent'];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
