<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Anime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaylistController extends Controller
{
    public function index()
    {
        // Tampilkan playlist milik user yang login
        $playlists = Playlist::where('user_id', Auth::id())->withCount('items')->latest()->get();
        return view('playlists.index', compact('playlists'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'anime_ids' => 'required|array',
        ]);

        $playlist = Playlist::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'is_public' => $request->has('is_public'), // Checkbox handling
        ]);

        foreach ($request->anime_ids as $index => $malId) {
            $anime = Anime::updateOrCreate(
                ['mal_id' => $malId],
                [
                    'title' => $request->anime_titles[$index] ?? 'Unknown', 
                    'poster_url' => $request->anime_images[$index] ?? null
                ]
            );
            $playlist->items()->attach($anime->id);
        }

        return redirect()->route('playlists.index')->with('success', 'Playlist dibuat!');
    }

    public function show(Playlist $playlist)
    {
        // Proteksi jika playlist private & bukan pemilik
        if (!$playlist->is_public && Auth::id() !== $playlist->user_id) {
            abort(403, 'Playlist ini bersifat pribadi.');
        }
        return view('playlists.show', compact('playlist'));
    }

    public function destroy(Playlist $playlist)
    {
        if (Auth::id() !== $playlist->user_id) return back()->with('error', 'Akses ditolak.');
        $playlist->delete();
        return redirect()->route('playlists.index')->with('success', 'Playlist dihapus.');
    }
}