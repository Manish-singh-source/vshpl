<?php

namespace App\Providers;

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
        // PHPFlasher injects its JS/CSS with root paths ("/vendor/flasher/..."), which 404 when the
        // site runs from a sub-folder (e.g. localhost/veena/public). Point them at the real public URL.
        if (!$this->app->runningInConsole()) {
            config([
                'flasher.main_script' => asset('vendor/flasher/flasher.min.js'),
                'flasher.styles' => [asset('vendor/flasher/flasher.min.css')],
            ]);
        }
    }
}
