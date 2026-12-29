<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class)->except(['destroy']);
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->middleware('admin')
        ->name('books.destroy');

    Route::resource('borrowings', BorrowingController::class)->except(['destroy']);
    Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])
        ->middleware('admin')
        ->name('borrowings.destroy');
});

require __DIR__.'/auth.php';
