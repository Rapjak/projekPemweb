<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\LikePlaylist; // Pastikan ini diimport

class Playlist extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi Many-to-Many ke Anime (Isi Playlist)
    public function items()
    {
        return $this->belongsToMany(Anime::class, 'playlist_items')
                    ->withPivot('notes')
                    ->withTimestamps();
    }
    
    // Relasi ke Tabel Like Khusus Playlist
    public function likes()
    {
        return $this->hasMany(LikePlaylist::class);
    }

    // Helper: Cek Like (Baru ditambahkan agar konsisten)
    public function isLikedBy($user)
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}