<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront route map
|--------------------------------------------------------------------------
|
| Keep this as the only file included from routes/web.php. Route declarations
| are split by responsibility so catalog, commerce, account and content routes
| can evolve independently without changing the integration point.
|
*/

require __DIR__.'/storefront/auth.php';

Route::name('storefront.')->group(function (): void {
    require __DIR__.'/storefront/catalog.php';
    require __DIR__.'/storefront/commerce.php';
    require __DIR__.'/storefront/account.php';
    require __DIR__.'/storefront/content.php';
});

require __DIR__.'/storefront/admin.php';
