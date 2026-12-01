<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\SubscriptionViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // 1. Home
    Route::get('/dashboard', [SubscriptionViewController::class, 'home'])->name('dashboard');

    // 2. Explore
    Route::get('/explore', [SubscriptionViewController::class, 'explore'])->name('explore');


    // 3. Subscription
    Route::get('/subscriptions', [SubscriptionViewController::class, 'subscriptions'])->name('subscriptions.index');

    // 4. Monthly Insight
    Route::get('/insights', [SubscriptionViewController::class, 'insights'])->name('insights');

    // 5. Setting
    Route::get('/settings', [SubscriptionViewController::class, 'settings'])->name('settings');

    // 6. Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
