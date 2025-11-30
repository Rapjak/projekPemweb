<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        
        // Data Thread
        $threads = $user->threads()->with('anime')->latest()->get();

        // Data Playlist (Public only, kecuali punya sendiri)
        $query = $user->playlists()->withCount('items')->latest();
        if (Auth::id() !== $user->id) {
            $query->where('is_public', true);
        }
        $playlists = $query->get();

        return view('profile.show', compact('user', 'threads', 'playlists'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->bio = $request->bio;

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->profile_picture = '/storage/' . $path;
        }

        $user->save();
        return redirect()->route('profile.show', $user->username);
    }

    public function follow(User $user)
    {
        $currentUser = Auth::user();
        if ($currentUser->id === $user->id) return back();

        if ($currentUser->isFollowing($user)) {
            $currentUser->following()->detach($user->id);
        } else {
            $currentUser->following()->attach($user->id);
        }
        return back();
    }
}