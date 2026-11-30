<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Javna stranica projekta -- jedna priča, jedna stranica.
Route::get('/', ProjectController::class)->name('home');
Route::get('stanovi/{code}', fn (string $code) => redirect()->to(route('home', ['stan' => $code]).'#stanovi'))->name('units.show');
Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

Route::redirect('dashboard', 'admin/dashboard')->middleware(['auth', 'verified'])->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
