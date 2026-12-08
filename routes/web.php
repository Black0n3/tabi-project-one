<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UnitSheetController;
use Illuminate\Support\Facades\Route;

// Javna stranica projekta -- jedna priča, jedna stranica.
Route::get('/', ProjectController::class)->name('home');
Route::get('stanovi/{code}', fn (string $code) => redirect()->to(route('home', ['stan' => $code]).'#stanovi'))->name('units.show');
Route::get('stanovi/{code}/pregled.jpg', [ProjectController::class, 'preview'])
    ->middleware('throttle:60,1')
    ->name('units.preview');
Route::get('stanovi/{unit}/prezentacija.pdf', UnitSheetController::class)
    ->middleware('throttle:30,1')
    ->name('units.sheet');

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

Route::redirect('dashboard', 'admin/dashboard')->middleware(['auth', 'verified'])->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
