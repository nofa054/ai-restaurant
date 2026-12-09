<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\DailySaleController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resources
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('menus', MenuItemController::class)->except(['show']);
    Route::resource('sales', DailySaleController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('reviews', ReviewController::class)->only(['index', 'create', 'store', 'destroy']);

    // AI Endpoints
    Route::post('/ai/generate-menu-desc', [AiController::class, 'generateMenuDescription'])->name('ai.menu-desc');
    Route::get('/ai/chat', [AiController::class, 'chat'])->name('ai.chat');
    Route::post('/ai/chat/send', [AiController::class, 'sendMessage'])->name('ai.chat.send');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
