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

        View::share('main_logo', GeneralSetting::where('slug', 'main-logo')->first());
        View::share('site_name', GeneralSetting::select('body')->where('slug', 'site-name')->first());
        View::share('site_title', GeneralSetting::select('body')->where('slug', 'site-title')->first());
        View::share('office_hours', GeneralSetting::select('body')->where('slug', 'office-hour')->first());
        View::share('our_location', GeneralSetting::select('body')->where('slug', 'our-location')->first());
        View::share('us_support', GeneralSetting::select('body')->where('slug', '24-us-support')->first());
        View::share('working_hours', GeneralSetting::select('body')->where('slug', 'working-hours')->first());
        View::share('about_our_academy', GeneralSetting::select('body')->where('slug', 'about-our-academy')->first());

        View::share('gallerye_menu', Gallery::latest()->get());
        View::share('disclosure_menu', MandatoryDisclosures::where('is_publish', true)->get());
        View::share('setting', Setting::first());
    }
}
