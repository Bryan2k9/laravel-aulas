<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController; 

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [PhotoController::class, 'index'])->name('dashboard');
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    
    Route::post('/dashboard', [PhotoController::class, 'like'])->name('photos.like');
});

require __DIR__ . '/auth.php';
