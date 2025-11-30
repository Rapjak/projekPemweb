<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
    use HasFactory;

    protected $guarded = []; 

    // Relasi ke Genre
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'anime_genre');
    }

    // Relasi ke Thread (Opsional, jika ingin lihat semua thread untuk anime ini)
    public function threads()
    {
        return $this->hasMany(Thread::class);
    }
}