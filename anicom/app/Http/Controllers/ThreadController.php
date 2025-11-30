<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Anime;
use App\Models\Thread;
use App\Models\Genre;

class ThreadController extends Controller
{
    // --- PERBAIKAN: Mengambil data anime lengkap saat form dibuka ---
    public function create(Request $request)
    {
        $malId = $request->query('anime_id'); // Ambil ID dari URL
        $preselectedAnime = null; // Default null

        if ($malId) {
            $token = Auth::user()->mal_access_token;
            // Fetch data spesifik anime untuk pre-selection
            $response = Http::withToken($token)->get("https://api.myanimelist.net/v2/anime/{$malId}", [
                'fields' => 'id,title,main_picture'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $preselectedAnime = [
                    'id' => $data['id'],
                    'title' => $data['title'],
                    'main_picture' => $data['main_picture'] ?? ['large' => null] // Ambil detail gambar
                ];
            }
        }
        
        // Kirim data preselectedAnime ke view. View akan langsung menyeleksinya.
        return view('threads.create', compact('preselectedAnime'));
    }
    // --- END PERBAIKAN CREATE ---

    public function searchAnime(Request $request)
    {
        $query = $request->query('q');
        if (!$query) return response()->json(['data' => []]);

        $token = Auth::user()->mal_access_token;
        $response = Http::withToken($token)->get('https://api.myanimelist.net/v2/anime', [
            'q' => $query, 'limit' => 5, 'fields' => 'id,title,main_picture'
        ]);

        if ($response->failed()) return response()->json(['data' => []]);

        $data = array_map(fn($item) => $item['node'], $response->json()['data'] ?? []);
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'anime_id_mal' => 'required',
            'rating' => 'required|numeric|min:0.5|max:5',
            'review' => 'nullable|string',
        ]);

        // 1. Ambil Detail Lengkap Anime dari MAL
        $token = Auth::user()->mal_access_token;
        $response = Http::withToken($token)->get('https://api.myanimelist.net/v2/anime/' . $request->anime_id_mal, [
            'fields' => 'id,title,main_picture,synopsis,mean,num_episodes,start_season,status,genres'
        ]);
        
        $malData = $response->json();

        // 2. Simpan Anime ke DB Lokal
        $anime = Anime::updateOrCreate(
            ['mal_id' => $malData['id']],
            [
                'title' => $malData['title'],
                'poster_url' => $malData['main_picture']['large'] ?? $malData['main_picture']['medium'],
                'synopsis' => $malData['synopsis'] ?? '',
                'score' => $malData['mean'] ?? 0,
                'episodes' => $malData['num_episodes'] ?? 0,
                'status' => $malData['status'] ?? '',
                'season' => $malData['start_season']['season'] ?? null,
                'year' => $malData['start_season']['year'] ?? null,
            ]
        );

        // 3. Simpan Genres
        if (isset($malData['genres'])) {
            $genreIds = [];
            foreach ($malData['genres'] as $g) {
                $genre = Genre::firstOrCreate(['mal_genre_id' => $g['id']], ['name' => $g['name']]);
                $genreIds[] = $genre->id;
            }
            $anime->genres()->sync($genreIds);
        }

        // 4. Buat Thread
        Thread::create([
            'user_id' => Auth::id(),
            'anime_id' => $anime->id,
            'rating' => $request->rating,
            'review' => $request->review ?? '',
        ]);

        return redirect()->route('dashboard')->with('success', 'Thread berhasil dibuat!');
    }

    public function edit(Thread $thread)
    {
        if (Auth::id() !== $thread->user_id) return back()->with('error', 'Akses ditolak.');
        return view('threads.edit', compact('thread'));
    }

    public function update(Request $request, Thread $thread)
    {
        if (Auth::id() !== $thread->user_id) return back()->with('error', 'Akses ditolak.');
        
        $request->validate(['rating' => 'required|numeric|min:0.5|max:5', 'review' => 'nullable|string']);
        
        $thread->update([
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return redirect()->route('dashboard')->with('success', 'Thread diperbarui!');
    }

    public function destroy(Thread $thread)
    {
        if (Auth::id() !== $thread->user_id) return back()->with('error', 'Akses ditolak.');
        $thread->delete();
        return back()->with('success', 'Thread dihapus.');
    }
}