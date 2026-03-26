<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\BooksController;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/books', [BooksController::class, 'index']);
Route::get('/books/{book}', [BooksController::class, 'show']);
Route::get('/books/{book}/chapters/{chapter}', [BooksController::class, 'chapter']);

require __DIR__.'/settings.php';
