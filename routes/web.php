<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppShopController;
use App\Http\Controllers\AppVetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site ─────────────────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/loja', [SiteController::class, 'shop'])->name('shop');
Route::get('/produto/{slug}', [SiteController::class, 'product'])->name('product');
Route::get('/servicos', [SiteController::class, 'services'])->name('services');
Route::get('/agendar', [SiteController::class, 'booking'])->name('booking');
Route::get('/carrinho', [CartController::class, 'index'])->name('cart');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (auth-gated, mock) ──────────────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/agenda', [AppVetController::class, 'agenda'])->name('app.agenda');
    Route::get('/app/pets', [AppVetController::class, 'pets'])->name('app.pets');
    Route::get('/app/prontuario/{id}', [AppVetController::class, 'medicalRecord'])->whereNumber('id')->name('app.record');
    Route::get('/app/produtos', [AppShopController::class, 'products'])->name('app.products');
    Route::get('/app/pedidos', [AppShopController::class, 'orders'])->name('app.orders');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
