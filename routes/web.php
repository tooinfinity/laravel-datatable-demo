<?php

use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
    Route::get('users', [UsersController::class, 'index'])->name('users');
    Route::post('users/bulk', [UsersController::class, 'bulk'])->name('users.bulk');
});

require __DIR__.'/settings.php';
