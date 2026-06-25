<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TrackController;

// ── Static / informational pages ────────────────────────────────────────────
Route::get('/',                  [PageController::class, 'home'])->name('home');
Route::get('/about',             [PageController::class, 'about'])->name('about');
Route::get('/faq',               [PageController::class, 'faq'])->name('faq');
Route::get('/track-order',       [TrackController::class, 'show'])->name('track-order');
Route::post('/track',            [TrackController::class, 'track'])->name('track');
Route::get('/order-history',     [TrackController::class, 'history'])->name('order.history');
Route::post('/order-history',    [TrackController::class, 'lookupHistory'])->name('order.lookup');
Route::get('/order-confirmed',   [PageController::class, 'orderConfirmed'])->name('order-confirmed');

// ── Shop & Product ───────────────────────────────────────────────────────────
Route::get('/shop',              [ShopController::class, 'index'])->name('shop');
Route::get('/product/{id}',      [ShopController::class, 'show'])->name('product');

// ── Cart ─────────────────────────────────────────────────────────────────────
Route::get( '/cart',             [CartController::class, 'index'])->name('cart');
Route::post('/cart/add',         [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update',      [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove',      [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout',    [CartController::class, 'checkout'])->name('cart.checkout');

// ── Wishlist ──────────────────────────────────────────────────────────────────
Route::get( '/wishlist',         [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/add',     [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove',  [WishlistController::class, 'remove'])->name('wishlist.remove');
Route::post('/wishlist/move-all',[WishlistController::class, 'moveAllToBag'])->name('wishlist.move-all');

// ── Contact ──────────────────────────────────────────────────────────────────
Route::get( '/contact',          [ContactController::class, 'show'])->name('contact');
Route::post('/contact/send',     [ContactController::class, 'send'])->name('contact.send');

// ── Admin ────────────────────────────────────────────────────────────────────
use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {
    Route::get(  '/login',    [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post( '/auth',     [AdminController::class, 'login'])->name('admin.auth');
    Route::get(  '/logout',   [AdminController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('/',             [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/products',             [AdminController::class, 'products'])->name('admin.products');
        Route::get('/products/create',      [AdminController::class, 'create'])->name('admin.products.create');
        Route::post('/products',            [AdminController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{id}/edit',   [AdminController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{id}',        [AdminController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{id}',     [AdminController::class, 'destroy'])->name('admin.products.destroy');
    });
});
