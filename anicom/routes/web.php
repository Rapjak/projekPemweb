<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AnimeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. Public Routes (Bisa diakses tanpa login) ---
Route::get('/', function () {
    return view('welcome');
})->name('login');

// --- 2. Auth Routes (MyAnimeList Login) ---
Route::get('/auth/mal', [AuthController::class, 'redirect'])->name('mal.login');
Route::get('/auth/mal/callback', [AuthController::class, 'callback']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- 3. Protected Routes (Harus Login) ---
Route::middleware('auth')->group(function () {
    
    // Dashboard (Home Feed)
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');

    // Global Search (Anime, User, Playlist)
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');

    // Threads (Rating & Review)
    Route::get('/threads/create', [ThreadController::class, 'create'])->name('threads.create');
    Route::post('/threads', [ThreadController::class, 'store'])->name('threads.store');
    Route::get('/threads/{thread}/edit', [ThreadController::class, 'edit'])->name('threads.edit');
    Route::put('/threads/{thread}', [ThreadController::class, 'update'])->name('threads.update');
    Route::delete('/threads/{thread}', [ThreadController::class, 'destroy'])->name('threads.destroy');
    
    // API Helper (Search Anime di Form Create)
    Route::get('/api/search-anime', [ThreadController::class, 'searchAnime']);

    // Comments
    Route::post('/threads/{thread}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Likes (Polymorphic Logic: Thread, Comment, Playlist)
    Route::post('/like/{type}/{id}', [LikeController::class, 'toggle'])->name('like.toggle');

    // Profile & Follow System
    // PENTING: Route 'edit' & 'update' harus di atas route 'show' (/u/{username})
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/u/{user}/follow', [ProfileController::class, 'follow'])->name('profile.follow');

    // Playlists (CRUD Lengkap)
    Route::resource('playlists', PlaylistController::class);
    
    // Route Detail Anime (Public via MAL ID)
    Route::get('/anime/{mal_id}', [AnimeController::class, 'show'])->name('anime.show');
});