<?php

use App\Http\Controllers\Shop\AccountController;
use App\Http\Controllers\Shop\AuthController;
use App\Http\Controllers\Shop\CartApiController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CategoryController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\CollectionPageController;
use App\Http\Controllers\Shop\ContactController;
use App\Http\Controllers\Shop\DepartmentController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\PageController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\SearchController;
use App\Http\Controllers\Shop\WishlistController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Root: redirect to preferred locale (cookie → Accept-Language → ar)
|--------------------------------------------------------------------------
*/
Route::get('/', function (\Illuminate\Http\Request $request) {
    // Cookie → explicit Accept-Language → default ar (spec §7)
    $cookie = $request->cookie('rawnaq_locale');
    if (in_array($cookie, SetLocale::SUPPORTED, true)) {
        return redirect()->to('/'.$cookie);
    }

    $header = $request->header('Accept-Language');
    if ($header && preg_match('/\b(en|ar)\b/i', $header, $m)) {
        return redirect()->to('/'.strtolower($m[1]));
    }

    return redirect()->to('/ar');
})->name('root');

/*
|--------------------------------------------------------------------------
| Storefront — every public route is prefixed by {locale} (ar|en)
|--------------------------------------------------------------------------
*/
Route::prefix('{locale}')
    ->whereIn('locale', ['ar', 'en'])
    ->middleware(['locale', 'web'])
    ->group(function () {

        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/search', [SearchController::class, 'index'])
            ->middleware('throttle:60,1')
            ->name('search');
        Route::get('/offers', [CollectionPageController::class, 'offers'])->name('offers');
        Route::get('/gifts', [CollectionPageController::class, 'gifts'])->name('gifts');
        Route::get('/new', [CollectionPageController::class, 'newArrivals'])->name('new-arrivals');
        Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
        Route::get('/products/by-ids', [ProductController::class, 'byIds'])->name('product.by-ids');

        // Static content
        Route::post('/newsletter', [\App\Http\Controllers\Shop\NewsletterController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('newsletter.subscribe');
        Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
        Route::get('/contact', [ContactController::class, 'create'])->name('contact');
        Route::post('/contact', [ContactController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('contact.store');

        // Cart
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::get('/cart/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/cart/checkout', [CheckoutController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('checkout.store');
        Route::post('/cart/buy-now', [CheckoutController::class, 'buyNow'])
            ->middleware('throttle:10,1')
            ->name('checkout.buy-now');

        // Cart JSON API (header badges / mini cart / cart page)
        Route::prefix('cart/api')->name('cart.api.')->middleware('throttle:60,1')->group(function () {
            Route::get('/', [CartApiController::class, 'index'])->name('index');
            Route::post('/items', [CartApiController::class, 'add'])->name('add');
            Route::patch('/items/{item}', [CartApiController::class, 'update'])->name('update');
            Route::delete('/items/{item}', [CartApiController::class, 'destroy'])->name('destroy');
        });

        // Wishlist
        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
        Route::post('/wishlist/sync', [WishlistController::class, 'sync'])
            ->middleware('throttle:60,1')
            ->name('wishlist.sync');

        // Orders (whatsapp handoff)
        Route::get('/order/{orderNumber}/whatsapp', [OrderController::class, 'whatsapp'])->name('order.whatsapp');
        Route::get('/order/{orderNumber}/thanks', [OrderController::class, 'thanks'])->name('order.thanks');

        // Auth (optional accounts — guests are the default path)
        Route::middleware('guest')->group(function () {
            Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [AuthController::class, 'login'])
                ->middleware('throttle:10,1')
                ->name('login.attempt');
            Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
            Route::post('/register', [AuthController::class, 'register'])
                ->middleware('throttle:5,1')
                ->name('register.store');
        });
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Account (requires login)
        Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
            Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
            Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
        });

        /*
         * Catch-alls MUST stay last: {departmentSlug} would otherwise swallow
         * /cart, /contact and friends.
         */
        Route::get('/{departmentSlug}', [DepartmentController::class, 'show'])->name('department.show');
        Route::get('/{departmentSlug}/{categorySlug}', [CategoryController::class, 'show'])->name('category.show');
    });
