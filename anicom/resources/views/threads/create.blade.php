<x-app-layout>
    <div class="container">
        <h1 style="margin-bottom: 20px; color: #00cec9;">Buat Thread Rating Baru</h1>
        
        <div class="card" x-data="{
            searchQuery: '{{ request('anime') }}',
            searchResults: [],
            selectedAnimeTitle: '',
            selectedAnimeId: null,
            selectedAnimeImage: '',
            isLoading: false,
            isAnimeSelected: false,
            
            // --- INISIALISASI (Periksa apakah data preselected ada) ---
            init() {
                // Controller sudah mengirim data preselectedAnime
                @if(isset($preselectedAnime) && $preselectedAnime)
                    this.selectAnime(@json($preselectedAnime));
                @endif
            },
            // ------------------------------------------------------------

            searchAnime() {
                if (this.searchQuery.length < 3) { this.searchResults = []; return; }
                this.isLoading = true;
                let currentQuery = this.searchQuery;
                fetch(`/api/search-anime?q=${this.searchQuery}`)
                    .then(response => response.json())
                    .then(data => {
                        if (currentQuery === this.searchQuery) { this.searchResults = data.data; }
                    })
                    .catch(error => console.error('Error:', error))
                    .finally(() => {
                        if (currentQuery === this.searchQuery) { this.isLoading = false; }
                    });
            },
            
            selectAnime(anime) {
                // Menentukan sumber gambar dari data API (Search) atau data Controller (Preselect)
                this.selectedAnimeImage = anime.main_picture?.large || anime.main_picture?.medium || anime.images?.jpg?.large_image_url || 'https://via.placeholder.com/80x120';
                
                this.selectedAnimeTitle = anime.title;
                this.selectedAnimeId = anime.id;
                this.isAnimeSelected = true;
                this.searchResults = []; 
                this.searchQuery = anime.title;
            }
        }">
            <form method="POST" action="{{ route('threads.store') }}">
                @csrf
                <input type="hidden" name="anime_title" x-model="selectedAnimeTitle">
                <input type="hidden" name="anime_id_mal" x-model="selectedAnimeId">
                <input type="hidden" name="anime_image_url" x-model="selectedAnimeImage">

                <div style="margin-bottom: 20px; position: relative;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">Cari Judul Anime</label>
                    <input type="text" x-model.debounce.500ms="searchQuery" @input="isAnimeSelected = false; searchAnime()" @keydown.enter.prevent="searchAnime()" 
                           :disabled="isAnimeSelected" {{-- Disable input jika sudah terseleksi --}}
                           placeholder="Ketik judul anime..." 
                           style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;">
                           
                    {{-- Tombol Ganti Anime --}}
                    <button type="button" x-show="isAnimeSelected" @click="isAnimeSelected = false; selectedAnimeId = null" 
                            style="position: absolute; right: 0; top: 30px; background: none; border: none; color: #ff4ecd; padding: 10px; cursor: pointer;">
                        [Ganti Anime]
                    </button>

                    <div x-show="isLoading" style="margin-top: 5px; color: #aaa;">Sedang mencari...</div>
                    <div x-show="!isAnimeSelected && searchResults.length > 0" style="position: absolute; width: 100%; background: #333; border: 1px solid #555; z-index: 10; max-height: 300px; overflow-y: auto; margin-top: 5px; border-radius: 4px;">
                        <template x-for="anime in searchResults" :key="anime.id">
                            <div @click="selectAnime(anime)" style="padding: 10px; cursor: pointer; display: flex; align-items: center; border-bottom: 1px solid #444;">
                                <img :src="anime.main_picture?.medium || anime.images?.jpg?.small_image_url" style="width: 40px; margin-right: 10px; border-radius: 4px;">
                                <span x-text="anime.title"></span>
                            </div>
                        </template>
                    </div>
                </div>
                
                <div x-show="isAnimeSelected" x-transition>
                    <div style="display: flex; gap: 20px; margin-bottom: 20px; background: #252525; padding: 15px; border-radius: 8px; align-items: center;">
                        <img :src="selectedAnimeImage" style="width: 80px; height: 120px; object-fit: cover; border-radius: 4px;">
                        <div><h3 x-text="selectedAnimeTitle" style="margin: 0; color: #00cec9;"></h3><p style="font-size: 0.9rem; color: #aaa;">Anime Terpilih</p></div>
                    </div>
                    
                    {{-- Rating Bintang --}}
                    <div class="form-group" style="margin-bottom: 20px;" x-data="{ currentRating: 0, hoverRating: 0, rate(star, e) { const r = e.target.getBoundingClientRect(); this.currentRating = (e.clientX - r.left < r.width/2) ? star - 0.5 : star; }, hover(star, e) { const r = e.target.getBoundingClientRect(); this.hoverRating = (e.clientX - r.left < r.width/2) ? star - 0.5 : star; } }">
                        <label style="display:block; margin-bottom:8px; font-weight:bold;">Rating (1-5)</label>
                        <input type="hidden" name="rating" :value="currentRating">
                        <div style="display: flex; gap: 5px; cursor: pointer;">
                            <template x-for="star in 5">
                                <div style="position: relative; width: 32px; height: 32px;" @click="rate(star, $event)" @mousemove="hover(star, $event)" @mouseleave="hoverRating = 0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                    <svg x-show="(hoverRating || currentRating) >= star" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#ffd700" stroke="#ffd700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; pointer-events: none;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                    <svg x-show="(hoverRating || currentRating) === star - 0.5" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="none" style="position: absolute; pointer-events: none;"><defs><linearGradient :id="'h'+star"><stop offset="50%" stop-color="#ffd700"/><stop offset="50%" stop-color="transparent"/></linearGradient></defs><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :fill="'url(#h'+star+')'" stroke="#ffd700" stroke-width="2"></polygon></svg>
                                </div>
                            </template>
                        </div>
                        <div style="margin-top: 5px; color: #00cec9; font-weight: bold;"><span x-text="currentRating > 0 ? currentRating + ' / 5' : 'Klik bintang'"></span></div>
                    </div>
                    <div style="margin-bottom: 20px;"><label style="display:block; margin-bottom:8px; font-weight:bold;">Review</label><textarea name="review" rows="4" style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;"></textarea></div>
                    <div style="text-align: right;"><button type="submit" class="btn btn--primary">Posting Thread</button></div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>