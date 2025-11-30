<x-app-layout>
    <div class="container" style="max-width: 600px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <h1 class="page-header" style="margin: 0;">Edit Profil</h1>
            <a href="{{ route('profile.show', $user->username) }}" class="btn" style="background: #333; color: #fff;">Batal</a>
        </div>
        <div class="card">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div style="text-align: center; margin-bottom: 30px;">
                    <img src="{{ $user->profile_picture ?? 'https://ui-avatars.com/api/?name='.$user->username.'&background=random' }}" style="width: 100px; height: 100px; border-radius: 50%; border: 4px solid #333; object-fit: cover; margin-bottom: 10px;">
                    <div style="font-size: 0.9rem; color: #aaa;">Foto Saat Ini</div>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">Ganti Foto Profil</label>
                    <input type="file" name="avatar" accept="image/*" style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;">
                    <p style="font-size: 0.8rem; color: #666; margin-top: 5px;">Format: JPG, PNG. Maksimal 2MB.</p>
                </div>
                <div style="margin-bottom: 30px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold;">Bio / Tentang Saya</label>
                    <textarea name="bio" rows="5" placeholder="Tulis sesuatu tentang dirimu..." style="width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 4px;">{{ old('bio', $user->bio) }}</textarea>
                </div>
                <button type="submit" class="btn btn--primary" style="width: 100%; padding: 12px;">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</x-app-layout>