<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Anime;
use App\Models\Thread;

class AnimeController extends Controller
{
    public function show($malId)
    {
        // 1. Ambil Detail dari API MAL (Live Data)
        $token = Auth::user()->mal_access_token;
        $response = Http::withToken($token)->get('https://api.myanimelist.net/v2/anime/' . $malId, [
            'fields' => 'id,title,main_picture,alternative_titles,start_date,end_date,synopsis,mean,rank,popularity,num_list_users,num_scoring_users,nsfw,created_at,updated_at,media_type,status,genres,my_list_status,num_episodes,start_season,broadcast,source,average_episode_duration,rating,pictures,background,related_anime,related_manga,recommendations,studios,statistics'
        ]);

        if ($response->failed()) {
            abort(404, 'Anime tidak ditemukan di MyAnimeList.');
        }

        $animeData = $response->json();

        // 2. Cek apakah anime ini sudah ada di Database Lokal kita?
        // (Untuk menampilkan Thread review dari komunitas kita sendiri)
        $localAnime = Anime::where('mal_id', $malId)->first();
        $relatedThreads = $localAnime ? $localAnime->threads()->with('user')->latest()->get() : collect([]);

        return view('animes.show', compact('animeData', 'relatedThreads'));
    }
}