<x-app-layout>
    <div class="container" x-data="liveSearch()">
        <h1 class="page-header" style="margin-bottom: 20px;">Pencarian Global</h1>

        <div class="card">
            <form @submit.prevent="performSearch()">
                <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                    <input type="text" x-model="query" @input.debounce.300ms="performSearch()" 
                           placeholder="Ketik untuk mencari..." 
                           style="flex-grow: 1; padding: 12px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px; font-size: 1.1rem;">
                </div>
                <div class="search-tabs" style="display: flex; gap: 10px; border-bottom: 1px solid #444; padding-bottom: 15px;">
                    <button type="button" @click="type='anime'; performSearch()" class="tab-btn" :class="type==='anime' ? 'active' : ''">Anime</button>
                    <button type="button" @click="type='users'; performSearch()" class="tab-btn" :class="type==='users' ? 'active' : ''">Users</button>
                    <button type="button" @click="type='playlists'; performSearch()" class="tab-btn" :class="type==='playlists' ? 'active' : ''">Playlists</button>
                </div>
            </form>
        </div>

        <div x-show="isLoading" style="text-align: center; color: #888; margin-top: 20px;">Sedang mencari...</div>

        <div class="card-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 30px;">
            <template x-for="item in results" :key="item.id">
                
                {{-- CARD ANIME --}}
                <div x-show="type === 'anime'" class="card" style="margin: 0; padding: 10px; text-align: center;">
                    <img :src="item.main_picture?.large || item.main_picture?.medium" style="width: 100%; height: 250px; object-fit: cover; border-radius: 4px; margin-bottom: 10px;">
                    <h4 x-text="item.title" style="margin: 0; font-size: 1rem; height: 40px; overflow: hidden;"></h4>
                    
                    {{-- TOMBOL LIHAT DETAIL (PERBAIKAN) --}}
                    <a :href="'/anime/' + item.id" class="btn" style="background: #333; font-size: 0.8rem; display: block; margin-top: 10px;">
                        Lihat Detail
                    </a>
                </div>

                {{-- CARD USER --}}
                <div x-show="type === 'users'" class="card" style="margin: 0; padding: 20px; text-align: center; display: flex; flex-direction: column; align-items: center;">
                    <img :src="item.profile_picture || 'https://ui-avatars.com/api/?name='+item.username+'&background=random'" style="width: 80px; height: 80px; border-radius: 50%; margin-bottom: 15px; border: 2px solid #00cec9;">
                    <h4 x-text="item.username" style="margin: 0 0 5px 0;"></h4>
                    <a :href="'/u/' + item.username" class="btn btn--primary" style="margin-top: 15px; width: 100%;">Lihat Profil</a>
                </div>

                {{-- CARD PLAYLIST --}}
                <div x-show="type === 'playlists'" class="card" style="margin: 0; display: flex; flex-direction: column;">
                    <div style="padding: 15px; flex-grow: 1;">
                        <h4 x-text="item.title" style="margin: 0;"></h4>
                        <p style="font-size: 0.8rem; color: #aaa;">oleh <span x-text="item.user?.username"></span></p>
                    </div>
                    <a :href="'/playlists/' + item.id" class="btn btn--primary" style="margin-top: 10px; text-align: center;">Lihat</a>
                </div>

            </template>
        </div>
    </div>

    <script>
        function liveSearch() {
            return {
                query: '',
                type: 'anime',
                results: [],
                isLoading: false,
                performSearch() {
                    if (this.query.length < 3) { this.results = []; return; }
                    this.isLoading = true;
                    fetch(`/search?q=${this.query}&type=${this.type}`, {
                        headers: { "X-Requested-With": "XMLHttpRequest" }
                    })
                    .then(res => res.json())
                    .then(data => { this.results = data; this.isLoading = false; });
                }
            }
        }
    </script>

    <style>
        .tab-btn { padding: 8px 20px; border-radius: 20px; background: #1f1f1f; color: #aaa; border: 1px solid #444; cursor: pointer; }
        .tab-btn.active { background: #00cec9; color: #000; font-weight: bold; border-color: #00cec9; }
    </style>
</x-app-layout>