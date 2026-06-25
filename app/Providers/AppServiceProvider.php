<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Supply cart/wishlist counts to the navbar on every request
        View::composer('partials.navbar', function ($view) {
            $cartCount    = collect(session('cart', []))->sum('qty');
            $wishlistCount = count(session('wishlist', []));
            $view->with(compact('cartCount', 'wishlistCount'));
        });
    }
}
