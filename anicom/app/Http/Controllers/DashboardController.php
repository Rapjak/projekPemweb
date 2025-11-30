<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Thread;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil ID teman yang difollow
        $followingIds = $user->following()->pluck('users.id');

        // Logic Feed: Punya Teman + Punya Sendiri + Trending (Rating >= 4.5)
        $threads = Thread::with(['user', 'anime', 'comments.user', 'likes'])
            ->whereIn('user_id', $followingIds)
            ->orWhere('user_id', $user->id)
            ->orWhere('rating', '>=', 4.5)
            ->latest()
            ->paginate(5); // Pagination 5 per halaman

        return view('dashboard', compact('threads'));
    }
}