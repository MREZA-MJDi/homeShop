<?php

use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CallbackRequestController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\StoreSettingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketingSectionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StorePageController;
use App\Http\Controllers\Storefront\AccountController;
use App\Http\Controllers\Storefront\AddressController;
use App\Http\Controllers\Storefront\AuthController;
use App\Http\Controllers\Storefront\BlogController;
use App\Http\Controllers\Storefront\CallbackController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CatalogController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\CompareController;
use App\Http\Controllers\Storefront\ContactController;
use App\Http\Controllers\Storefront\ContentController;
use App\Http\Controllers\Storefront\EmailVerificationController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\NewsletterController;
use App\Http\Controllers\Storefront\SitemapController;
use App\Http\Controllers\Storefront\ProductController as StoreProductController;
use App\Http\Controllers\Storefront\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication and account verification
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/password/forgot', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/password/email', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/password/reset/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/password/reset', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});
Route::middleware('auth')->group(function (): void {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Public storefront and customer routes
|--------------------------------------------------------------------------
*/
Route::name('storefront.')->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
    Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
    Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
    Route::get('/shop', [CatalogController::class, 'shop'])->name('shop.index');
    Route::get('/search', [CatalogController::class, 'search'])->name('search');
    Route::get('/categories', [CatalogController::class, 'categories'])->name('categories.index');
    Route::get('/categories/{slug}', [CatalogController::class, 'category'])->name('categories.show');
    Route::get('/offers', [CatalogController::class, 'offers'])->name('offers');
    Route::get('/products/{slug}', [StoreProductController::class, 'show'])->name('products.show');
    Route::post('/products/{slug}/reviews', [StoreProductController::class, 'review'])
        ->middleware('auth')->name('products.reviews.store');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [CartController::class, 'store'])->middleware('throttle:30,1')->name('cart.items.store');
    Route::patch('/cart/items/{itemId}', [CartController::class, 'update'])
        ->where('itemId', '[A-Za-z0-9:_-]+')->name('cart.items.update');
    Route::delete('/cart/items/{itemId}', [CartController::class, 'destroy'])
        ->where('itemId', '[A-Za-z0-9:_-]+')->name('cart.items.destroy');
    Route::post('/cart/coupon', [CartController::class, 'coupon'])->middleware('throttle:10,1')->name('cart.coupon');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/items', [WishlistController::class, 'store'])->name('wishlist.items.store');
    Route::delete('/wishlist/items/{productId}', [WishlistController::class, 'destroy'])
        ->whereNumber('productId')->name('wishlist.items.destroy');

    Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
    Route::post('/compare/items', [CompareController::class, 'store'])->name('compare.items.store');
    Route::delete('/compare/items/{productId}', [CompareController::class, 'destroy'])
        ->whereNumber('productId')->name('compare.items.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::middleware('auth')->group(function (): void {
        Route::get('/account', [AccountController::class, 'index'])->name('account.index');
        Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders.index');
        Route::get('/account/orders/{orderId}', [AccountController::class, 'order'])
            ->whereNumber('orderId')->name('account.orders.show');
        Route::get('/account/profile', [AccountController::class, 'editProfile'])->name('account.profile.edit');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::get('/account/addresses', [AddressController::class, 'index'])->name('account.addresses.index');
        Route::get('/account/addresses/create', [AddressController::class, 'create'])->name('account.addresses.create');
        Route::post('/account/addresses', [AddressController::class, 'store'])->name('account.addresses.store');
        Route::get('/account/addresses/{addressId}/edit', [AddressController::class, 'edit'])
            ->whereNumber('addressId')->name('account.addresses.edit');
        Route::put('/account/addresses/{addressId}', [AddressController::class, 'update'])
            ->whereNumber('addressId')->name('account.addresses.update');
        Route::delete('/account/addresses/{addressId}', [AddressController::class, 'destroy'])
            ->whereNumber('addressId')->name('account.addresses.destroy');
    });

    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
    Route::post('/callback-requests', [CallbackController::class, 'store'])
        ->middleware('throttle:5,1')->name('callback.store');
    Route::post('/newsletter', [NewsletterController::class, 'store'])
        ->middleware('throttle:5,1')->name('newsletter.store');
    Route::get('/about', [ContentController::class, 'about'])->name('pages.about');
    Route::get('/shipping', [ContentController::class, 'shipping'])->name('pages.shipping');
    Route::get('/returns', [ContentController::class, 'returns'])->name('pages.returns');
    Route::get('/faq', [ContentController::class, 'faq'])->name('pages.faq');
    Route::get('/terms', [ContentController::class, 'terms'])->name('pages.terms');
    Route::get('/privacy', [ContentController::class, 'privacy'])->name('pages.privacy');
    Route::get('/pages/{slug}', [ContentController::class, 'show'])
        ->where('slug', '[A-Za-z0-9-]+')->name('pages.show');
});

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
| Keep all management endpoints behind verified, allow-listed admin access.
*/
Route::middleware(['auth', 'store.admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('brands', BrandController::class)->except(['show']);
    Route::resource('coupons', CouponController::class)->except(['show']);
    Route::resource('shipping', ShippingMethodController::class)->except(['show'])->parameters(['shipping' => 'shippingMethod']);
    Route::get('/settings', [StoreSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [StoreSettingController::class, 'update'])->name('settings.update');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::resource('blog', BlogPostController::class)->except(['show'])->parameters(['blog' => 'post']);
    Route::resource('pages', StorePageController::class)->except(['show']);
    Route::get('/marketing/sections', [MarketingSectionController::class, 'index'])->name('marketing.sections.index');
    Route::patch('/marketing/sections/{section}', [MarketingSectionController::class, 'update'])->name('marketing.sections.update');
    Route::get('/callback-requests', [CallbackRequestController::class, 'index'])->name('callbacks.index');
    Route::patch('/callback-requests/{callbackRequest}', [CallbackRequestController::class, 'update'])->name('callbacks.update');
});
