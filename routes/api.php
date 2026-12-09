<?php

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'ok' => true,
        'service' => 'laravel-api',
        'timestamp' => now()->toISOString(),
    ]);
});

Route::get('/restaurants', function () {
    $restaurants = User::query()
        ->select(['id', 'name', 'restaurant_name'])
        ->whereNotNull('restaurant_name')
        ->latest()
        ->get();

    return response()->json(['data' => $restaurants]);
});

Route::get('/menus', function () {
    $menus = MenuItem::query()
        ->with(['category:id,name,icon', 'user:id,name,restaurant_name'])
        ->latest()
        ->get();

    return response()->json(['data' => $menus]);
});
