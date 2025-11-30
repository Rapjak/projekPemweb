<x-app-layout>
    <div class="container">
        
        {{-- Header Playlist --}}
        <div class="card" style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 30px;">
            {{-- Cover Playlist --}}
            <div style="width: 200px; height: 300px; background: #333; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                @if($playlist->items->count() > 0) 
                    <img src="{{ $playlist->items->first()->poster_url }}" style="width: 100%; height: 100%; object-fit: cover;"> 
                @else 
                    <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #666;">No Cover</div> 
                @endif
            </div>

            {{-- Info Playlist --}}
            <div style="flex-grow: 1;">
                <div style="margin-bottom: 10px; font-size: 0.9rem; color: #00cec9; text-transform: uppercase; font-weight: bold;">
                    Playlist {{ $playlist->is_public ? '' : '🔒' }}
                </div>
                
                <h1 style="margin: 0 0 15px 0; font-size: 2.5rem; line-height: 1.1;">{{ $playlist->title }}</h1>
                
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                    <img src="{{ $playlist->user->profile_picture ?? 'https://ui-avatars.com/api/?name='.$playlist->user->username.'&background=random' }}" 
                         style="width: 30px; height: 30px; border-radius: 50%;">
                    <a href="{{ route('profile.show', $playlist->user->username) }}" style="color: white; font-weight: bold; text-decoration: none;">
                        {{ $playlist->user->username }}
                    </a>
                    <span style="color: #666;">• {{ $playlist->items->count() }} Anime</span>
                </div>

                <p style="color: #ccc; line-height: 1.6; font-size: 1rem; max-width: 600px;">
                    {{ $playlist->description ?? 'Tidak ada deskripsi.' }}
                </p>
                
                {{-- Actions --}}
                <div style="margin-top: 20px; display: flex; gap: 10px; align-items: center;">
                    <form action="{{ route('like.toggle', ['type' => 'playlist', 'id' => $playlist->id]) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn" style="background: #333; color: white; display: flex; align-items: center; gap: 5px; padding: 10px 20px;">
                            @if($playlist->likes()->where('user_id', Auth::id())->exists()) 
                                <span style="color: #ff4ecd;">❤</span> Disukai 
                            @else 
                                <span style="color: #aaa;">❤</span> Suka 
                            @endif
                        </button>
                    </form>
                    <span style="color: #aaa;">{{ $playlist->likes->count() }} Likes</span>

                    @if(Auth::id() === $playlist->user_id)
                        <form action="{{ route('playlists.destroy', $playlist->id) }}" method="POST" onsubmit="return confirm('Hapus playlist?');">
                            @csrf @method('DELETE')
                            <button type="submit" style="background: #ff4ecd; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">Hapus Playlist</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar Anime dalam Playlist --}}
        <h2 style="margin-bottom: 20px; border-bottom: 1px solid #333; padding-bottom: 10px;">Daftar Anime</h2>
        
        <div style="display: grid; gap: 15px;">
            @forelse($playlist->items as $index => $anime)
                <div class="card" style="margin: 0; display: flex; align-items: center; padding: 15px;">
                    
                    {{-- Nomor Urut --}}
                    <div style="font-size: 1.5rem; font-weight: bold; color: #444; width: 40px; text-align: center; margin-right: 15px;">
                        {{ $index + 1 }}
                    </div>
                    
                    {{-- Poster (LINK) --}}
                    <a href="{{ route('anime.show', $anime->mal_id) }}">
                        <img src="{{ $anime->poster_url }}" 
                             style="width: 50px; height: 75px; object-fit: cover; border-radius: 4px; margin-right: 20px; transition: transform 0.2s;"
                             onmouseover="this.style.transform='scale(1.05)'" 
                             onmouseout="this.style.transform='scale(1)'">
                    </a>

                    <div style="flex-grow: 1;">
                        {{-- Judul (LINK) --}}
                        <a href="{{ route('anime.show', $anime->mal_id) }}" style="text-decoration: none;">
                            <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #fff; transition: color 0.2s;"
                                onmouseover="this.style.color='#00cec9'" 
                                onmouseout="this.style.color='#fff'">
                                {{ $anime->title }}
                            </h3>
                        </a>
                        
                        <a href="{{ route('threads.create') }}?anime={{ urlencode($anime->title) }}" style="font-size: 0.8rem; color: #00cec9; text-decoration: none;">
                            Buat Review
                        </a>
                    </div>

                    {{-- Score --}}
                    @if($anime->score) 
                        <div style="text-align: right;">
                            <div style="font-size: 0.8rem; color: #aaa;">MAL Score</div>
                            <div style="font-size: 1.1rem; font-weight: bold; color: #ffd700;">★ {{ $anime->score }}</div>
                        </div> 
                    @endif
                </div>
            @empty
                <div style="text-align: center; color: #666; padding: 30px;">Playlist ini masih kosong.</div>
            @endforelse
        </div>

    </div>
</x-app-layout>