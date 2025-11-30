<x-app-layout>
    <div class="container">
        <h1 class="page-header" style="margin-bottom: 30px;">Threads Terbaru</h1>

        @forelse ($threads as $thread)
            <div class="card">
                {{-- Header Thread --}}
                <div class="card__header">
                    <div style="display: flex; align-items: flex-start; gap: 15px;">
                        
                        {{-- LINK KE DETAIL ANIME (POSTER) --}}
                        <a href="{{ route('anime.show', $thread->anime->mal_id) }}">
                            <img src="{{ $thread->anime->poster_url ?? 'https://via.placeholder.com/50x70' }}" alt="Poster" style="width: 50px; border-radius: 4px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        </a>

                        <div>
                            {{-- LINK KE DETAIL ANIME (JUDUL) --}}
                            <a href="{{ route('anime.show', $thread->anime->mal_id) }}" style="text-decoration: none;">
                                <h2 class="card__title" style="transition: color 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#00cec9'">
                                    {{ $thread->anime->title ?? 'Judul Tidak Ditemukan' }}
                                </h2>
                            </a>

                            <div class="card__meta">
                                <a href="{{ route('profile.show', $thread->user->username) }}" style="color: #00cec9; text-decoration: none; font-weight: bold;">
                                    {{ $thread->user->username ?? 'User' }}
                                </a>
                                <span> | {{ $thread->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Body Thread --}}
                <div class="card__body">
                    <p style="font-size: 1.1rem;">Rating: <strong style="color: #ffd700;">{{ $thread->rating }}/5</strong> ⭐</p>
                    @if ($thread->review)
                        <div style="margin-top: 10px; line-height: 1.6; color: #ddd;">
                            {{ $thread->review }}
                        </div>
                    @endif

                    {{-- TOMBOL LIKE THREAD --}}
                    <div style="margin-top: 15px; display: flex; align-items: center; gap: 5px;">
                        <form action="{{ route('like.toggle', ['type' => 'thread', 'id' => $thread->id]) }}" method="POST">
                            @csrf
                            <button type="submit" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                @if($thread->isLikedBy(Auth::user()))
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#ff4ecd" stroke="#ff4ecd" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                                @endif
                            </button>
                        </form>
                        <span style="font-size: 0.9rem; color: #aaa;">{{ $thread->likes->count() }} Likes</span>
                    </div>
                </div>

                {{-- AREA KOMENTAR --}}
                <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #333;" x-data="{ visibleCount: 3 }">
                    <h4 style="margin: 0 0 10px 0; font-size: 0.9rem; color: #888;">Komentar</h4>

                    @php
                        $comments = $thread->comments->sortByDesc('created_at')->values();
                        $totalComments = $comments->count();
                    @endphp

                    @if($totalComments > 0)
                        <div class="comments-list">
                            @foreach($comments as $index => $comment)
                                <div x-show="{{ $index }} < visibleCount" x-transition
                                     style="background: #2a2a2a; padding: 10px; border-radius: 4px; margin-bottom: 8px; 
                                            border-left: {{ $index > 0 ? '2px solid #444' : 'none' }}; 
                                            position: relative; padding-right: 60px;">
                                    <div>
                                        <a href="{{ route('profile.show', $comment->user->username) }}" style="color: #00cec9; text-decoration: none; font-weight: bold;">
                                            {{ $comment->user->username ?? 'User' }}:
                                        </a>
                                        <span style="color: #ddd;">{{ $comment->body }}</span>
                                        <div style="font-size: 0.7rem; color: #666; margin-top: 5px;">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                    <div style="position: absolute; top: 10px; right: 10px; display: flex; align-items: center; gap: 5px;">
                                        <form action="{{ route('like.toggle', ['type' => 'comment', 'id' => $comment->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0; display: flex;">
                                                @if($comment->isLikedBy(Auth::user()))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#ff4ecd" stroke="#ff4ecd" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                                                @endif
                                            </button>
                                        </form>
                                        @if($comment->likes->count() > 0)
                                            <span style="font-size: 0.75rem; color: #888;">{{ $comment->likes->count() }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div x-show="visibleCount < {{ $totalComments }}" style="margin-top: 5px;">
                            <span @click="visibleCount += 5" style="font-size: 0.8rem; color: #aaa; cursor: pointer; user-select: none; text-decoration: underline;">
                                ▼ Lihat komentar lainnya...
                            </span>
                        </div>
                    @else
                        <p style="font-size: 0.8rem; color: #666; margin-bottom: 10px;">Belum ada komentar.</p>
                    @endif

                    <form action="{{ route('comments.store', $thread->id) }}" method="POST" style="margin-top: 15px; display: flex; gap: 10px;">
                        @csrf
                        <img src="{{ Auth::user()->profile_picture ?? 'https://ui-avatars.com/api/?name='.Auth::user()->username.'&background=random' }}" 
                             alt="Me" style="width: 35px; height: 35px; border-radius: 50%;">
                        <input type="text" name="body" placeholder="Tulis komentar..." required
                               style="flex-grow: 1; background: #2a2a2a; border: 1px solid #444; color: white; padding: 8px 15px; border-radius: 20px; outline: none;">
                        <button type="submit" style="background: none; border: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00cec9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card" style="text-align: center; padding: 50px;">
                <p>Belum ada thread yang dibuat.</p>
                <br>
                <a href="{{ route('threads.create') }}" class="btn btn--primary">Buat Thread Pertama</a>
            </div>
        @endforelse
    </div>
</x-app-layout>