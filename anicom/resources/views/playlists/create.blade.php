<x-app-layout>
    <div class="container">
        <h1 class="page-header" style="margin-bottom: 20px;">Buat Playlist Baru</h1>
        <div class="card" x-data="playlistForm()">
            <form method="POST" action="{{ route('playlists.store') }}">
                @csrf
                <div style="margin-bottom: 20px;"><label style="display:block; margin-bottom:8px; font-weight:bold;">Judul Playlist</label><input type="text" name="title" required placeholder="Contoh: Anime Isekai Terbaik" style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;"></div>
                <div style="margin-bottom: 20px;"><label style="display:block; margin-bottom:8px; font-weight:bold;">Deskripsi</label><textarea name="description" rows="3" placeholder="Ceritakan sedikit tentang playlist ini..." style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;"></textarea></div>
                {{-- OPSI PRIVATE --}}
                <div style="margin-bottom: 20px;"><label style="display:flex; align-items:center; gap: 10px; cursor: pointer;"><input type="checkbox" name="is_public" value="1" checked style="width: 20px; height: 20px;"><span>Setel sebagai Publik (Semua orang bisa lihat)</span></label></div>
                <hr style="border: 0; border-top: 1px solid #444; margin: 30px 0;">
                <div style="margin-bottom: 20px; position: relative;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold; color: #00cec9;">Tambahkan Anime</label>
                    <input type="text" x-model.debounce.500ms="searchQuery" @input="searchAnime()" @keydown.enter.prevent="searchAnime()" placeholder="Cari judul anime..." style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;">
                    <div x-show="searchResults.length > 0" style="position: absolute; width: 100%; background: #333; border: 1px solid #555; z-index: 10; max-height: 250px; overflow-y: auto; margin-top: 5px; border-radius: 4px;">
                        <template x-for="anime in searchResults" :key="anime.id">
                            <div @click="addAnime(anime)" style="padding: 10px; cursor: pointer; display: flex; align-items: center; border-bottom: 1px solid #444;" class="hover-bg"><img :src="anime.main_picture?.medium" style="width: 30px; margin-right: 10px;"><span x-text="anime.title"></span></div>
                        </template>
                    </div>
                </div>
                <div style="margin-bottom: 30px;">
                    <h4 style="margin-bottom: 10px; color: #888;">Anime: (<span x-text="selectedAnimes.length"></span>)</h4>
                    <div style="display: grid; gap: 10px;">
                        <template x-for="(anime, index) in selectedAnimes" :key="index">
                            <div style="background: #2a2a2a; padding: 10px; border-radius: 4px; display: flex; align-items: center; border: 1px solid #444;">
                                <input type="hidden" name="anime_ids[]" :value="anime.id"><input type="hidden" name="anime_titles[]" :value="anime.title"><input type="hidden" name="anime_images[]" :value="anime.main_picture?.large">
                                <img :src="anime.main_picture?.medium" style="width: 40px; height: 60px; object-fit: cover; margin-right: 15px; border-radius: 4px;">
                                <div style="flex-grow: 1; font-weight: bold;" x-text="anime.title"></div>
                                <button type="button" @click="removeAnime(index)" style="background: #ff4ecd; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Hapus</button>
                            </div>
                        </template>
                    </div>
                </div>
                <button type="submit" class="btn btn--primary" style="width: 100%; padding: 15px;">Simpan Playlist</button>
            </form>
        </div>
    </div>
    <script>function playlistForm() { return { searchQuery: '', searchResults: [], selectedAnimes: [], searchAnime() { if (this.searchQuery.length < 3) { this.searchResults = []; return; } fetch(`/api/search-anime?q=${this.searchQuery}`).then(res => res.json()).then(data => { this.searchResults = data.data; }); }, addAnime(anime) { if (!this.selectedAnimes.find(a => a.id === anime.id)) { this.selectedAnimes.push(anime); } this.searchQuery = ''; this.searchResults = []; }, removeAnime(index) { this.selectedAnimes.splice(index, 1); } } }</script>
    <style>.hover-bg:hover { background-color: #444; }</style>
</x-app-layout>