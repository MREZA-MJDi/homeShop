<?php

namespace App\Providers;

use App\Services\Storefront\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class StorefrontServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.storefront', function ($view): void {
            $view->with([
                'cartCount' => app(CartService::class)->count(),
                'popularSearches' => config('storefront.popular_searches', []),
            ]);
        });
    }
}
