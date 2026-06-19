<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Dashboard::class)->name('home');
Route::get('/leaderboard', \App\Livewire\Leaderboard::class)->name('leaderboard');
Route::get('/market/{market}', \App\Livewire\TradingRoom::class)->name('market.show');
Route::get('/topup', \App\Livewire\TopUp::class)->middleware(['auth'])->name('topup');
Route::get('/profile', \App\Livewire\Profile::class)->middleware(['auth'])->name('profile');
Route::get('/store', \App\Livewire\Store::class)->middleware(['auth'])->name('store');
Route::get('/u/{username}', \App\Livewire\PublicProfile::class)->name('public.profile');
Route::get('/admin', \App\Livewire\Admin\Dashboard::class)->middleware(['auth'])->name('admin');

// Frontend Auth
Route::get('/login', \App\Livewire\Auth\Login::class)->name('login')->middleware('guest');
Route::get('/register', \App\Livewire\Auth\Register::class)->name('register')->middleware('guest');
Route::get('/terms', App\Livewire\Terms::class)->name('terms');

Route::post('/logout', function () {
    \Illuminate\Support\Facades\Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');
