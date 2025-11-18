<?php

use App\Http\Controllers\ProductController; // <-- Add this import at the top
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Product Management Routes
Route::middleware('auth')->group(function () {
    // This one line creates 7 routes: index, create, store, show, edit, update, destroy
    Route::resource('products', ProductController::class);
});


require __DIR__.'/auth.php';
