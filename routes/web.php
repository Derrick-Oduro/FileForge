<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/explore', function () {
    return view('explore');
})->middleware(['auth', 'verified'])->name('explore');

Route::get('/community', function () {
    return view('community');
})->middleware(['auth', 'verified'])->name('community');

Route::get('/dashboard', function () {
    return redirect()->route('explore');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes with sidebar navigation
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile.index');
    
    Route::get('/profile/dashboard', function () {
        return view('profile.index');
    })->name('profile.dashboard');
    
    Route::get('/profile/earnings', function () {
        return view('profile.index');
    })->name('profile.earnings');
    
    Route::get('/profile/messages', function () {
        return view('profile.index');
    })->name('profile.messages');
    
    Route::get('/profile/settings', function () {
        return view('profile.index');
    })->name('profile.settings');

    // Original profile routes for form submissions
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Custom auth routes
Route::middleware('guest')->group(function () {
    Route::get('/Login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/Login', [AuthenticatedSessionController::class, 'store']);
    
    Route::get('/register', function () {
        return view('register');
    })->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Logout route
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

require __DIR__.'/auth.php';
