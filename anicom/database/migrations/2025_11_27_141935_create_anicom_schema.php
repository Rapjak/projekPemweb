<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Animes
        Schema::create('animes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mal_id')->unique();
            $table->string('title');
            $table->string('poster_url')->nullable();
            $table->text('synopsis')->nullable();
            $table->float('score')->nullable();
            $table->integer('episodes')->nullable();
            $table->string('season')->nullable();
            $table->integer('year')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Genres
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mal_genre_id')->unique();
            $table->string('name');
        });

        // 3. Pivot Anime-Genre
        Schema::create('anime_genre', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained('animes')->onDelete('cascade');
            $table->foreignId('genre_id')->constrained('genres')->onDelete('cascade');
        });

        // 4. Tabel Threads
        Schema::create('threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('anime_id')->constrained('animes')->onDelete('cascade');
            $table->decimal('rating', 3, 1); // 1.0 - 10.0 (atau 5.0)
            $table->text('review')->nullable();
            $table->timestamps();
        });

        // 5. Tabel Playlists
        Schema::create('playlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        // 6. Tabel Playlist Items
        Schema::create('playlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playlist_id')->constrained('playlists')->onDelete('cascade');
            $table->foreignId('anime_id')->constrained('animes')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 7. Tabel Follows
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('followed_id')->constrained('users')->onDelete('cascade');
            $table->timestamps(); // created_at
        });

        // 8. Tabel Comments
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('thread_id')->constrained('threads')->onDelete('cascade');
            $table->text('body');
            $table->timestamps();
        });

        // 9. Like Threads
        Schema::create('like_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('thread_id')->constrained('threads')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'thread_id']); // Gaboleh like 2x
        });

        // 10. Like Comments
        Schema::create('like_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('comment_id')->constrained('comments')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'comment_id']);
        });

        // 11. Like Playlists
        Schema::create('like_playlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('playlist_id')->constrained('playlists')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'playlist_id']);
        });
    }

    public function down(): void
    {
        // Urutan drop harus dibalik agar tidak error constraint
        Schema::dropIfExists('like_playlists');
        Schema::dropIfExists('like_comments');
        Schema::dropIfExists('like_threads');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('follows');
        Schema::dropIfExists('playlist_items');
        Schema::dropIfExists('playlists');
        Schema::dropIfExists('threads');
        Schema::dropIfExists('anime_genre');
        Schema::dropIfExists('genres');
        Schema::dropIfExists('animes');
    }
};