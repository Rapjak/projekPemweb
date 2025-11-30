<x-app-layout>
    <div class="container">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 class="page-header" style="margin-bottom: 0;">Playlist Saya</h1>
            <a href="{{ route('playlists.create') }}" class="btn btn--primary">Buat Playlist Baru</a>
        </div>

        @if (session('success')) 
            <div style="background: #00cec9; color: #000; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div> 
        @endif

        <div class="card-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
            @forelse ($playlists as $playlist)
                
                {{-- UBAH DIV MENJADI A (LINK) --}}
                <a href="{{ route('playlists.show', $playlist->id) }}" 
                   class="card playlist-card"
                   style="margin: 0; display: flex; flex-direction: column; height: 100%; padding: 0; overflow: hidden; text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s;">
                    
                    {{-- Bagian Cover --}}
                    <div style="height: 160px; background: #2a2a2a; position: relative;">
                        @if($playlist->items->count() > 0) 
                            <img src="{{ $playlist->items->first()->poster_url }}" style="width: 100%; height: 100%; object-fit: cover;"> 
                        @else 
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #666;">No Cover</div> 
                        @endif
                        
                        {{-- Badge Jumlah --}}
                        <div style="position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.8); color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
                            {{ $playlist->items_count }} Anime
                        </div>
                    </div>

                    {{-- Bagian Isi (Tanpa Tombol) --}}
                    <div style="padding: 15px; flex-grow: 1; display: flex; flex-direction: column; background: #1f1f1f;">
                        <h3 style="margin: 0 0 5px 0; color: #fff; font-size: 1.1rem; line-height: 1.3;">
                            {{ Str::limit($playlist->title, 40) }}
                        </h3>
                        <p style="color: #aaa; font-size: 0.85rem; line-height: 1.4; margin: 0;">
                            {{ Str::limit($playlist->description, 80) ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                </a>

            @empty
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <p style="color: #888;">Kamu belum punya playlist.</p>
                    <br>
                    <a href="{{ route('playlists.create') }}" class="btn btn--primary">Buat yang Pertama!</a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Tambahan CSS Hover Effect --}}
    <style>
        .playlist-card:hover {
            transform: translateY(-5px); /* Naik sedikit saat dihover */
            box-shadow: 0 10px 20px rgba(0,0,0,0.5); /* Bayangan lebih dalam */
            border-color: #00cec9; /* Opsional: ubah warna border jadi cyan */
        }
        .playlist-card:hover h3 {
            color: #00cec9 !important; /* Judul jadi cyan saat hover */
        }
    </style>
</x-app-layout>