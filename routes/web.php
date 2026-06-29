<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pricing', function () {
    return view('pricing');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/integration', function () {
    return view('integration');
});

Route::get('/about', function () {
    return view('about');
});


Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});

Route::get('/terms-of-service', function () {
    return view('terms-of-service');
});

Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chatbots', [\App\Http\Controllers\DashboardController::class, 'chatbots'])->name('dashboard.chatbots.index');
    Route::get('/chatbots/create', [\App\Http\Controllers\DashboardController::class, 'createChatbot'])->name('dashboard.chatbots.create');
    Route::get('/logs', [\App\Http\Controllers\DashboardController::class, 'logs'])->name('dashboard.logs');
    Route::get('/settings', [\App\Http\Controllers\DashboardController::class, 'settings'])->name('dashboard.settings');
});
