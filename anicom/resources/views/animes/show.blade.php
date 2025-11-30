<x-app-layout>
    <div class="container">
        
        {{-- Tombol Kembali --}}
        <a href="{{ url()->previous() }}" class="btn" style="background: #333; color: #fff; display: inline-block; margin-bottom: 20px;">
            &larr; Kembali
        </a>

        <div class="card">
            
            {{-- HEADER JUDUL --}}
            <div style="border-bottom: 1px solid #444; padding-bottom: 20px; margin-bottom: 20px;">
                <h1 style="margin: 0 0 5px 0; font-size: 2.5rem; line-height: 1.1; color: #fff;">
                    {{ $animeData['title'] }}
                </h1>
                @if(isset($animeData['alternative_titles']['en']))
                    <h3 style="margin: 0; font-size: 1.1rem; color: #888; font-weight: normal;">
                        {{ $animeData['alternative_titles']['en'] }}
                    </h3>
                @endif
            </div>

            {{-- LAYOUT UTAMA: FLEX --}}
            <div style="display: flex; gap: 30px; flex-wrap: wrap; align-items: flex-start;">
                
                {{-- KOLOM 1 (KIRI): HANYA POSTER & TOMBOL --}}
                <div style="flex-shrink: 0; width: 100%; max-width: 240px;">
                    <img src="{{ $animeData['main_picture']['large'] ?? $animeData['main_picture']['medium'] }}" 
                         style="width: 100%; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
                    
                    {{-- Tombol Aksi --}}
                    <a href="{{ route('threads.create') }}?anime={{ urlencode($animeData['title']) }}" 
                       class="btn btn--primary" 
                       style="display: block; text-align: center; margin-top: 15px; width: 100%; font-weight: bold;">
                       Buat Review ✎
                    </a>
                </div>

                {{-- KOLOM 2 (KANAN): DATA & SINOPSIS --}}
                <div style="flex-grow: 1; width: 100%;">
                    
                    {{-- DATA STATISTIK (SEKARANG DI KANAN POSTER) --}}
                    <div style="background: #252525; padding: 20px; border-radius: 8px; border: 1px solid #333; margin-bottom: 25px;">
                        
                        {{-- Grid Data Utama --}}
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 20px; text-align: center;">
                            
                            {{-- Score --}}
                            <div style="border-right: 1px solid #444;">
                                <span style="color: #aaa; font-size: 0.85rem; display: block; margin-bottom: 5px;">Score</span>
                                <div style="font-size: 1.8rem; font-weight: bold; color: #ffd700;">★ {{ $animeData['mean'] ?? 'N/A' }}</div>
                                <div style="font-size: 0.7rem; color: #666;">{{ number_format($animeData['num_scoring_users'] ?? 0) }} users</div>
                            </div>

                            {{-- Episodes --}}
                            <div>
                                <span style="color: #aaa; font-size: 0.85rem; display: block; margin-bottom: 5px;">Episodes</span>
                                <div style="font-size: 1.2rem; font-weight: bold; color: #fff;">{{ $animeData['num_episodes'] ?? '?' }}</div>
                            </div>

                            {{-- Status --}}
                            <div>
                                <span style="color: #aaa; font-size: 0.85rem; display: block; margin-bottom: 5px;">Status</span>
                                <div style="font-size: 1rem; color: #00cec9; text-transform: capitalize;">{{ str_replace('_', ' ', $animeData['status'] ?? '-') }}</div>
                            </div>

                            {{-- Season --}}
                            <div>
                                <span style="color: #aaa; font-size: 0.85rem; display: block; margin-bottom: 5px;">Season</span>
                                <div style="font-size: 1rem; color: #fff; text-transform: capitalize;">
                                    {{ $animeData['start_season']['season'] ?? '' }} {{ $animeData['start_season']['year'] ?? '' }}
                                </div>
                            </div>

                            {{-- Source --}}
                            <div>
                                <span style="color: #aaa; font-size: 0.85rem; display: block; margin-bottom: 5px;">Source</span>
                                <div style="font-size: 1rem; color: #fff; text-transform: capitalize;">{{ $animeData['source'] ?? '-' }}</div>
                            </div>

                        </div>

                        {{-- Genre (Baris Baru dalam kotak data) --}}
                        <div style="border-top: 1px solid #444; margin-top: 15px; padding-top: 15px;">
                            <span style="color: #aaa; font-size: 0.85rem; margin-right: 10px;">Genres:</span>
                            @foreach($animeData['genres'] ?? [] as $genre)
                                <span style="background: #121212; padding: 4px 10px; border-radius: 15px; font-size: 0.8rem; color: #ccc; display: inline-block; margin-right: 5px; margin-bottom: 5px; border: 1px solid #444;">
                                    {{ $genre['name'] }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- SINOPSIS --}}
                    <h3 style="border-bottom: 2px solid #00cec9; padding-bottom: 10px; margin-bottom: 15px; display: inline-block; color: #fff;">
                        Sinopsis
                    </h3>
                    <p style="color: #ccc; line-height: 1.8; font-size: 1rem; margin-bottom: 40px; white-space: pre-line;">
                        {{ $animeData['synopsis'] ?? 'Tidak ada sinopsis untuk anime ini.' }}
                    </p>

                    {{-- REVIEW KOMUNITAS --}}
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #444; padding-bottom: 10px;">
                        <h3 style="margin: 0; color: #00cec9;">Review Komunitas ({{ $relatedThreads->count() }})</h3>
                    </div>

                    <div class="card-grid" style="display: grid; gap: 15px;">
                        @forelse($relatedThreads as $thread)
                            <div style="background: #252525; padding: 15px; border-radius: 8px; border: 1px solid #333; display: flex; gap: 15px;">
                                <img src="{{ $thread->user->profile_picture ?? 'https://ui-avatars.com/api/?name='.$thread->user->username.'&background=random' }}" 
                                     style="width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0;">
                                
                                <div style="flex-grow: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <a href="{{ route('profile.show', $thread->user->username) }}" style="color: #fff; text-decoration: none; font-weight: bold;">
                                            {{ $thread->user->username }}
                                        </a>
                                        <div style="color: #ffd700; font-weight: bold; font-size: 0.9rem;">
                                            {{ $thread->rating }}/5 ⭐
                                        </div>
                                    </div>
                                    @if($thread->review)
                                        <p style="color: #ccc; font-size: 0.9rem; line-height: 1.4;">
                                            "{{ Str::limit($thread->review, 200) }}"
                                        </p>
                                    @else
                                        <p style="color: #666; font-size: 0.8rem; font-style: italic;">Tidak ada review tertulis.</p>
                                    @endif
                                    <div style="font-size: 0.75rem; color: #666; margin-top: 8px;">
                                        {{ $thread->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; padding: 30px; background: #252525; border-radius: 8px; border: 1px dashed #444;">
                                <p style="color: #888; margin-bottom: 10px;">Belum ada yang me-review anime ini.</p>
                                <a href="{{ route('threads.create') }}?anime={{ urlencode($animeData['title']) }}" class="btn btn--primary" style="font-size: 0.9rem;">
                                    Jadilah yang pertama!
                                </a>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>