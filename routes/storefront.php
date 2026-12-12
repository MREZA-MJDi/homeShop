<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RezHome route map
|--------------------------------------------------------------------------
|
| Public storefront/customer routes and private administration routes are
| loaded from separate files. The admin boundary is registered explicitly
| here so it cannot silently remain an unused integration snippet.
|
*/

require __DIR__.'/storefront/auth.php';

Route::name('storefront.')->group(function (): void {
    require __DIR__.'/storefront/catalog.php';
    require __DIR__.'/storefront/commerce.php';
    require __DIR__.'/storefront/account.php';
    require __DIR__.'/storefront/content.php';
});

<<<<<<< HEAD
require __DIR__.'/storefront/admin.php';
=======
require __DIR__.'/admin.php';
>>>>>>> cae6d5ac3f4c7b86fa6338664c18e3910ecd6867
