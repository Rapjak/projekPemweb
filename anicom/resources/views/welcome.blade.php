<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #121212; color: #fff; height: 100vh; overflow: hidden; }
        .hero { height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: radial-gradient(circle at center, #1f1f1f 0%, #121212 100%); padding: 20px; }
        h1 { font-size: 3.5rem; margin-bottom: 10px; color: #00cec9; text-shadow: 0 0 20px rgba(0, 206, 201, 0.3); }
        p.subtitle { font-size: 1.2rem; color: #aaa; margin-bottom: 40px; max-width: 600px; line-height: 1.6; }
        .actions { display: flex; flex-direction: column; gap: 15px; width: 100%; max-width: 320px; }
        .btn { padding: 14px 0; text-decoration: none; font-weight: 600; border-radius: 8px; font-size: 1rem; transition: 0.3s; display: block; width: 100%; border: 2px solid transparent; }
        .btn-primary { background-color: #00cec9; color: #000; }
        .btn-primary:hover { background-color: #00b5b0; box-shadow: 0 0 15px rgba(0, 206, 201, 0.4); }
        .btn-outline { background-color: transparent; color: #fff; border-color: #444; }
        .btn-outline:hover { border-color: #fff; background-color: rgba(255,255,255,0.05); }
        .info-text { margin-top: 20px; font-size: 0.85rem; color: #666; }
    </style>
</head>
<body>
    <section class="hero">
        <h1>AnimeRecs</h1>
        <p class="subtitle">Platform komunitas untuk rating, review, dan berbagi playlist anime favoritmu.</p>
        <div class="actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
            @else
                <a href="{{ route('mal.login') }}" class="btn btn-primary">Masuk dengan MyAnimeList</a>
                <a href="https://myanimelist.net/register" target="_blank" class="btn btn-outline">Belum punya akun? Daftar MAL</a>
            @endauth
        </div>
        @guest <div class="info-text">*Kami menggunakan akun MyAnimeList untuk autentikasi.</div> @endguest
    </section>
</body>
</html>