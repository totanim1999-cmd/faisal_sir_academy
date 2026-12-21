<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SiteSetting;
use App\Support\Cart;
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.custom');

        View::composer('partials.header', function ($view) {
            $view->with('cartCount', Cart::count());
        });

        View::composer('*', function ($view) {
            $view->with('siteSettings', SiteSetting::current());
        });

        View::composer(['partials.header', 'partials.footer'], function ($view) {
            $view->with('navCategories', Category::orderBy('order')->orderBy('name')->get());
        });
    }
}
