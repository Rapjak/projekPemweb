<x-app-layout>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 class="page-header" style="margin: 0;">Edit Thread</h1>
            <a href="{{ route('dashboard') }}" class="btn" style="background: #333; color: white;">Batal</a>
        </div>
        <div class="card">
            <div style="display: flex; gap: 20px; margin-bottom: 30px; background: #252525; padding: 15px; border-radius: 8px;">
                <img src="{{ $thread->anime->poster_url }}" alt="Cover" style="width: 80px; border-radius: 4px;">
                <div><h3 style="margin: 0 0 5px 0; color: #00cec9;">{{ $thread->anime->title }}</h3><p style="font-size: 0.9rem; color: #aaa;">Mengedit review kamu</p></div>
            </div>
            <form method="POST" action="{{ route('threads.update', $thread->id) }}" x-data="{ currentRating: {{ $thread->rating }}, hoverRating: 0, rate(star, e) { const r = e.target.getBoundingClientRect(); this.currentRating = (e.clientX - r.left < r.width/2) ? star - 0.5 : star; }, hover(star, e) { const r = e.target.getBoundingClientRect(); this.hoverRating = (e.clientX - r.left < r.width/2) ? star - 0.5 : star; } }">
                @csrf @method('PUT')
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="display:block; margin-bottom:8px; font-weight:bold;">Rating (1-5)</label>
                    <input type="hidden" name="rating" :value="currentRating">
                    <div style="display: flex; gap: 5px; cursor: pointer;">
                        <template x-for="star in 5">
                            <div style="position: relative; width: 32px; height: 32px;" @click="rate(star, $event)" @mousemove="hover(star, $event)" @mouseleave="hoverRating = 0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                <svg x-show="(hoverRating || currentRating) >= star" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#ffd700" stroke="#ffd700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; pointer-events: none;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                <svg x-show="(hoverRating || currentRating) === star - 0.5" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="none" style="position: absolute; pointer-events: none;"><defs><linearGradient :id="'he'+star"><stop offset="50%" stop-color="#ffd700"/><stop offset="50%" stop-color="transparent"/></linearGradient></defs><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" :fill="'url(#he'+star+')'" stroke="#ffd700" stroke-width="2"></polygon></svg>
                            </div>
                        </template>
                    </div>
                    <div style="margin-top: 5px; color: #00cec9; font-weight: bold;"><span x-text="currentRating + ' / 5'"></span></div>
                </div>
                <div style="margin-bottom: 20px;"><label style="display:block; margin-bottom:8px; font-weight:bold;">Review Singkat</label><textarea name="review" rows="4" style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;">{{ old('review', $thread->review) }}</textarea></div>
                <div style="text-align: right;"><button type="submit" class="btn btn--primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
</x-app-layout>