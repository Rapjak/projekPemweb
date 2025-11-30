<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\LikeThread; // Pastikan ini diimport

class Thread extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relasi ke Tabel Like Khusus Thread
    public function likes()
    {
        return $this->hasMany(LikeThread::class);
    }

    // Helper: Cek Like
    public function isLikedBy($user)
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}