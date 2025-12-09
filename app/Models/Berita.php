<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'kategori', 'isi', 'foto', 'view'];

    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    public function incrementView()
    {
        $this->increment('view');
    }
}
