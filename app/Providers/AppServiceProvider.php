<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // $photo('listings') can be used in EVERY Blade view.
        // It gives back a CSS background value with two layers:
        //   1) our own copy in public/images/listings.jpg (top layer)
        //   2) the same photo on Unsplash (shows through if the file is missing)
        View::share('photo', function (string $name): string {
            return "url('" . asset("images/{$name}.jpg") . "'), url('" . config("dwello.photos.{$name}") . "')";
        });
    }
}
