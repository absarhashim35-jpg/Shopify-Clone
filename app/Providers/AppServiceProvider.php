<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Music;
use App\Models\Video;
use App\Models\HeroSlide;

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
        View::composer('Website._master', function ($view) {
            $view->with([
                'musics'    => Music::with('artist')->get(),
                'videosall' => Video::with('artist')->get(),
                'slides'    => HeroSlide::orderBy('sort_order')->get(),
            ]);
        });
    }
}