<?php

namespace App\Providers;

use App\Models\GeneralLanding;
use App\Models\Visitor;
use Illuminate\Support\Facades\Schema;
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
        if (Schema::hasTable('general_landings')) {
            View::share('generalLanding', GeneralLanding::first());
        }
        if (Schema::hasTable('visitors')) {
            View::share('totalVisitors', Visitor::count());
        }
    }
}
