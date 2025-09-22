<?php

use Illuminate\Support\Facades\Route;
// use App\Models\User;
// use App\Livewire\Settings\Password;
// use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Profile;
use App\Livewire\Posts\Table;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('post', Table::class)->name('posts.index');

Route::view('dashboard', 'dashboard')
->middleware(['auth','verified'])
->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    // Route::get('settings/password', Profile::class)->name('settings.password');
    // Route::get('settings/appearance', Profile::class)->name('settings.appearance');
});

require __DIR__ .'/auth.php';
