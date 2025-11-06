<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VocabularyController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();
Route::get('/vocab', [VocabularyController::class, 'index'])->name('vocab.index');
Route::get('/', function () {
    return view('home'); // make sure this file exists: resources/views/home.blade.php
})->name('home');
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/books', function () {
    return view('books');
})->name('books');

Route::get('/lessons', function () {
    return view('lessons');
})->name('lessons');

/*Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

require __DIR__.'/auth.php';
