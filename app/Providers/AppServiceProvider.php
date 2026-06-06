<?php

namespace App\Providers;

use App\Models\Gallery;
use App\Models\GeneralSetting;
use App\Models\MandatoryDisclosures;
use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        View::share('gallerye_menu', Gallery::latest()->get());
        View::share('disclosure_menu', MandatoryDisclosures::where('is_publish', true)->get());
        View::share('setting', Setting::first());
    }
}
