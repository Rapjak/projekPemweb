<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public $timestamps = false; 
    protected $guarded = [];

    public function animes()
    {
        return $this->belongsToMany(Anime::class, 'anime_genre');
    }
}