<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Contracts\Factory as Socialite;
use App\Socialite\MyAnimeListProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $socialite = $this->app->make(Socialite::class);
        
        $socialite->extend('myanimelist', function ($app) use ($socialite) {
            $config = $app['config']['services.myanimelist'];
            return $socialite->buildProvider(MyAnimeListProvider::class, $config)
                ->enablePKCE(); 
        });
        
        Paginator::useBootstrapFive();
    }
}