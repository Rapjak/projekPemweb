<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Playlist;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // Jika bukan AJAX, return view
        if (!$request->wantsJson() && !$request->ajax()) {
            return view('search.index');
        }

        // Logic API Search
        $query = $request->input('q');
        $type = $request->input('type', 'anime');
        $results = [];

        if ($query) {
            if ($type === 'anime') {
                $token = Auth::user()->mal_access_token;
                $response = Http::withToken($token)->get('https://api.myanimelist.net/v2/anime', [
                    'q' => $query, 'limit' => 10, 'fields' => 'id,title,main_picture'
                ]);
                if ($response->successful()) {
                    $results = array_map(fn($i) => $i['node'], $response->json()['data'] ?? []);
                }
            } 
            elseif ($type === 'users') {
                $results = User::where('username', 'LIKE', "%{$query}%")
                            ->where('id', '!=', Auth::id())
                            ->get();
            } 
            elseif ($type === 'playlists') {
                $results = Playlist::where('title', 'LIKE', "%{$query}%")
                            ->where('is_public', true)
                            ->with('user')->withCount('items')
                            ->get();
            }
        }

        return response()->json($results);
    }
}