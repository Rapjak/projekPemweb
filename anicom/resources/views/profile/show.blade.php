<x-app-layout>
    <div class="container">
        
        {{-- Header Profil --}}
        <div class="card" style="text-align: center; padding: 30px; margin-bottom: 30px;">
            <img src="{{ $user->profile_picture ?? 'https://ui-avatars.com/api/?name='.$user->username.'&background=random&size=128' }}" 
                 style="width: 100px; height: 100px; border-radius: 50%; border: 4px solid #333; margin-bottom: 15px; object-fit: cover;">
            
            <h1 style="margin: 0; color: #fff;">{{ $user->username }}</h1>
            <p style="color: #aaa; margin-top: 5px;">Bergabung sejak {{ $user->created_at->format('M Y') }}</p>
            
            @if($user->bio) 
                <div style="margin-top: 20px; color: #ccc; font-style: italic; max-width: 500px; margin-left: auto; margin-right: auto; line-height: 1.5;">
                    "{{ $user->bio }}"
                </div> 
            @endif

            <div style="display: flex; justify-content: center; gap: 40px; margin: 25px 0;">
                <div style="text-align: center;">
                    <strong style="display: block; font-size: 1.4rem; color: #00cec9;">{{ $user->threads->count() }}</strong>
                    <span style="font-size: 0.85rem; color: #888;">Threads</span>
                </div>
                <div style="text-align: center;">
                    <strong style="display: block; font-size: 1.4rem; color: #fff;">{{ $user->followers->count() }}</strong>
                    <span style="font-size: 0.85rem; color: #888;">Followers</span>
                </div>
                <div style="text-align: center;">
                    <strong style="display: block; font-size: 1.4rem; color: #fff;">{{ $user->following->count() }}</strong>
                    <span style="font-size: 0.85rem; color: #888;">Following</span>
                </div>
            </div>

            @if(Auth::id() !== $user->id)
                <form action="{{ route('profile.follow', $user->id) }}" method="POST">
                    @csrf
                    @if(Auth::user()->isFollowing($user)) 
                        <button type="submit" class="btn" style="background: #333; color: #fff; padding: 10px 30px; border: 1px solid #444;">Unfollow</button>
                    @else 
                        <button type="submit" class="btn btn--primary" style="padding: 10px 30px;">Follow</button> 
                    @endif
                </form>
            @else 
                <a href="{{ route('profile.edit') }}" class="btn" style="background: #333; color: #fff; padding: 10px 30px; text-decoration: none; border: 1px solid #444;">Edit Profil ✏️</a> 
            @endif
        </div>

        {{-- TAB ACTIVITY (DIPERBAIKI) --}}
        <div x-data="{ activeTab: 'threads' }">
            
            {{-- Navigasi Tab --}}
            <div style="display: flex; gap: 0; border-bottom: 2px solid #333; margin-bottom: 25px;">
                
                <button @click="activeTab = 'threads'" 
                        class="tab-button"
                        :class="activeTab === 'threads' ? 'active' : ''">
                    Threads
                </button>

                <button @click="activeTab = 'playlists'" 
                        class="tab-button"
                        :class="activeTab === 'playlists' ? 'active' : ''">
                    Playlists
                </button>

            </div>

            {{-- Style Khusus Tab (Scoped) --}}
            <style>
                .tab-button {
                    background: none;
                    border: none;
                    padding: 15px 30px;
                    font-size: 1rem;
                    font-weight: 600;
                    color: #888;
                    cursor: pointer;
                    position: relative;
                    bottom: -2px; /* Supaya garis border nempel */
                    transition: 0.3s;
                    font-family: inherit;
                }
                .tab-button:hover {
                    color: #fff;
                }
                .tab-button.active {
                    color: #00cec9;
                    border-bottom: 2px solid #00cec9;
                }
            </style>

            {{-- KONTEN THREADS --}}
            <div x-show="activeTab === 'threads'" x-transition.opacity>
                <div class="card-grid" style="display: grid; gap: 20px;">
                    @forelse($threads as $thread)
                        <div class="card" style="margin-bottom: 0;">
                            <div style="display: flex; gap: 15px; align-items: flex-start;">
                                <a href="{{ route('anime.show', $thread->anime->mal_id) }}">
                                    <img src="{{ $thread->anime->poster_url }}" style="width: 60px; border-radius: 4px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                </a>
                                <div>
                                    <a href="{{ route('anime.show', $thread->anime->mal_id) }}" style="text-decoration: none;">
                                        <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #00cec9;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#00cec9'">{{ $thread->anime->title }}</h3>
                                    </a>
                                    <div style="font-size: 0.95rem; color: #ffd700; font-weight: bold; margin-bottom: 5px;">
                                        Rating: {{ $thread->rating }}/5 ⭐
                                    </div>
                                    <div style="font-size: 0.8rem; color: #666;">
                                        {{ $thread->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                            @if($thread->review) 
                                <div style="margin-top: 15px; font-size: 0.95rem; color: #ccc; border-top: 1px solid #333; padding-top: 15px; line-height: 1.5;">
                                    "{{ Str::limit($thread->review, 150) }}"
                                </div> 
                            @endif
                        </div>
                    @empty 
                        <div style="text-align: center; padding: 50px; color: #666; border: 1px dashed #333; border-radius: 8px;">
                            <p>User ini belum membuat thread apapun.</p>
                        </div> 
                    @endforelse
                </div>
            </div>

            {{-- KONTEN PLAYLISTS --}}
            <div x-show="activeTab === 'playlists'" x-transition.opacity style="display: none;">
                <div class="card-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
                    @forelse($playlists as $playlist)
                        <div class="card" style="margin: 0; display: flex; flex-direction: column; height: 100%; padding: 0; overflow: hidden;">
                            <div style="height: 140px; background: #2a2a2a; position: relative;">
                                @if($playlist->items->count() > 0 && $playlist->items->first()) 
                                    <img src="{{ $playlist->items->first()->poster_url }}" style="width: 100%; height: 100%; object-fit: cover;"> 
                                @else 
                                    <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #666;">No Cover</div> 
                                @endif
                                <div style="position: absolute; bottom: 5px; right: 5px; background: rgba(0,0,0,0.8); color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem;">{{ $playlist->items_count }} Anime</div>
                            </div>
                            
                            <div style="padding: 15px; flex-grow: 1; display: flex; flex-direction: column;">
                                <h4 style="margin: 0 0 5px 0; font-size: 1rem; color: #fff;">{{ Str::limit($playlist->title, 30) }}</h4>
                                <p style="font-size: 0.8rem; color: #aaa; line-height: 1.3; flex-grow: 1;">{{ Str::limit($playlist->description, 40) ?: 'Tanpa deskripsi' }}</p>
                                <a href="{{ route('playlists.show', $playlist->id) }}" class="btn btn--primary" style="margin-top: 15px; text-align: center; font-size: 0.9rem; display: block;">Lihat</a>
                            </div>
                        </div>
                    @empty 
                        <div style="grid-column: 1 / -1; text-align: center; padding: 50px; color: #666; border: 1px dashed #333; border-radius: 8px;">
                            <p>User ini belum membuat playlist publik.</p>
                        </div> 
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>