<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LikeThread;
use App\Models\LikeComment;
use App\Models\LikePlaylist;

class LikeController extends Controller
{
    public function toggle($type, $id)
    {
        $userId = Auth::id();
        $likeModel = null;
        $columnName = '';

        // Tentukan Model & Kolom FK berdasarkan tipe
        switch ($type) {
            case 'thread':
                $likeModel = LikeThread::class;
                $columnName = 'thread_id';
                break;
            case 'comment':
                $likeModel = LikeComment::class;
                $columnName = 'comment_id';
                break;
            case 'playlist':
                $likeModel = LikePlaylist::class;
                $columnName = 'playlist_id';
                break;
            default:
                abort(404);
        }

        // Cek Like (Query Manual)
        $existingLike = $likeModel::where('user_id', $userId)->where($columnName, $id)->first();

        if ($existingLike) {
            $existingLike->delete(); // Unlike
        } else {
            $likeModel::create(['user_id' => $userId, $columnName => $id]); // Like
        }

        return back();
    }
}