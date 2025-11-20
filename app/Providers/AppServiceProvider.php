<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Objective;
use App\Models\Service;
use App\Models\HeroBanner;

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
        // Share objectives and services globally
        View::share('objectives', Objective::all());
        View::share('services', Service::all());

        // Fetch the first hero banner and share it globally
        $banner = HeroBanner::first();
        View::share('banner', $banner);
    }
}
