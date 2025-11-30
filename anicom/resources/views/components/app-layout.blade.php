<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #121212; color: #fff; margin: 0; }
        .navbar { background: #1f1f1f; padding: 0.8rem 2rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; position: sticky; top: 0; z-index: 50; }
        .navbar a { color: #ccc; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .navbar a:hover, .navbar .active { color: #00cec9; }
        .navbar .brand { font-weight: bold; font-size: 1.5rem; color: #00cec9; }
        .nav-items { display: flex; align-items: center; gap: 25px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        /* Dropdown & Components */
        .dropdown { position: relative; }
        .dropdown-menu { display: none; position: absolute; top: 100%; right: 0; background: #252525; border: 1px solid #444; border-radius: 4px; min-width: 150px; padding: 5px 0; z-index: 100; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        .dropdown-menu a, .dropdown-menu button { display: block; padding: 10px 15px; color: #fff; text-align: left; width: 100%; background: none; border: none; cursor: pointer; font-family: inherit; font-size: 0.9rem; text-decoration: none; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: #333; color: #00cec9; }
        
        /* Card & Button */
        .card { background: #1f1f1f; border-radius: 8px; padding: 20px; margin-bottom: 20px; border: 1px solid #333; }
        .card__header { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .card__title { margin: 0; font-size: 1.2rem; color: #00cec9; }
        .card__meta { font-size: 0.85rem; color: #aaa; margin-top: 5px; }
        .btn { padding: 8px 16px; border-radius: 4px; text-decoration: none; font-weight: 600; display: inline-block; cursor: pointer; border: none; }
        .btn--primary { background-color: #00cec9; color: #000; }
        
        /* Pagination Dark Mode */
        .pagination { display: flex; list-style: none; padding: 0; gap: 5px; }
        .page-item .page-link { background-color: #2a2a2a; border: 1px solid #444; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 4px; transition: 0.2s; }
        .page-item .page-link:hover { background-color: #444; color: #00cec9; }
        .page-item.active .page-link { background-color: #00cec9; color: #000; font-weight: bold; border-color: #00cec9; }
        .page-item.disabled .page-link { background-color: #1f1f1f; color: #444; cursor: not-allowed; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="brand">AnimeRecs</a>
        
        <div class="nav-items" x-data="{ openCreate: false, openProfile: false }">
            {{-- 1. HOME --}}
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Home</a>

            {{-- 2. CREATE (Dropdown) --}}
            <div class="dropdown" @click.outside="openCreate = false">
                <a href="#" @click.prevent="openCreate = !openCreate" :class="openCreate ? 'active' : ''">Create ▾</a>
                <div class="dropdown-menu" x-show="openCreate" style="display: none;" :style="openCreate ? 'display: block' : ''">
                    <a href="{{ route('threads.create') }}">Buat Thread</a>
                    <a href="{{ route('playlists.create') }}">Buat Playlist</a>
                </div>
            </div>

            {{-- 3. SEARCH --}}
            <a href="{{ route('search.index') }}" class="{{ request()->routeIs('search.index') ? 'active' : '' }}">Search</a>

            {{-- 4. PROFILE (Dropdown) --}}
            <div class="dropdown" @click.outside="openProfile = false">
                <a href="#" @click.prevent="openProfile = !openProfile" style="display: flex; align-items: center; gap: 8px;">
                    <img src="{{ Auth::user()->profile_picture ?? 'https://ui-avatars.com/api/?name='.Auth::user()->username.'&background=random' }}" 
                         style="width: 30px; height: 30px; border-radius: 50%; border: 1px solid #444;">
                </a>
                <div class="dropdown-menu" x-show="openProfile" style="display: none;" :style="openProfile ? 'display: block' : ''">
                    <a href="{{ route('profile.show', Auth::user()->username) }}">Profil Saya</a>
                    <a href="{{ route('playlists.index') }}">Playlist Saya</a>
                    <div style="border-top: 1px solid #333; margin: 5px 0;"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="color: #ff4ecd;">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>