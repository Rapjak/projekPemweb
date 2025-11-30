<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Thread;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Thread $thread)
    {
        $request->validate(['body' => 'required|string|max:1000']);

        Comment::create([
            'user_id' => Auth::id(),
            'thread_id' => $thread->id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Komentar terkirim.');
    }

    public function destroy(Comment $comment)
    {
        if (Auth::id() !== $comment->user_id) return back()->with('error', 'Akses ditolak.');
        
        $comment->delete();
        return back()->with('success', 'Komentar dihapus.');
    }
}