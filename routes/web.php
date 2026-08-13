<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\BrandController;
Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/lang/{lang}', [LanguageController::class, 'switchLanguage'])->name('lang.switch');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.send');
    Route::get('/login/verify', [AuthController::class, 'showVerify'])->name('login.verify.show');
    Route::post('/login/verify', [AuthController::class, 'verifyCode'])->name('login.verify');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/product/{id}', [HomeController::class, 'show'])->name('product.show');
    Route::get('/profile/complete', [AuthController::class, 'showCompleteProfile'])->name('profile.complete.show');
    Route::post('/profile/complete', [AuthController::class, 'storeProfile'])->name('profile.complete.store');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/products/create', [AdminController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroy'])->name('products.destroy');
    Route::get('/lang/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'ru', 'tm'])) {
        session()->put('locale', $lang);
    }
    return redirect()->back();
})->name('lang.switch');
});
});