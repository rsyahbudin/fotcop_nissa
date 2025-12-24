<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

// Public frontend pages
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/services', function () {
    return view('pages.services');
})->name('services');

Route::get('/portfolio', function () {
    return view('pages.portfolio');
})->name('portfolio');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Dashboard redirect (for Fortify login redirect)
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Dashboard (auth required)
Route::prefix('admin')->middleware(['auth', 'verified'])->name('admin.')->group(function () {
    Volt::route('/', 'admin.index')->name('dashboard');
    Volt::route('/settings', 'admin.settings')->name('settings');
    Volt::route('/services', 'admin.services.index')->name('services');
    Volt::route('/services/create', 'admin.services.form')->name('services.create');
    Volt::route('/services/{service}/edit', 'admin.services.form')->name('services.edit');
    Volt::route('/portfolios', 'admin.portfolios.index')->name('portfolios');
    Volt::route('/portfolios/create', 'admin.portfolios.form')->name('portfolios.create');
    Volt::route('/portfolios/{portfolio}/edit', 'admin.portfolios.form')->name('portfolios.edit');
    Volt::route('/categories', 'admin.categories')->name('categories');
    Volt::route('/features', 'admin.features')->name('features');
    Volt::route('/team', 'admin.team.index')->name('team');
    Volt::route('/testimonials', 'admin.testimonials')->name('testimonials');
});

// User settings
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
