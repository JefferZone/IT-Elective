<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DisplayHelloWorld;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

// Automatically redirect the root URL to /helloworld
Route::redirect('/', '/helloworld');

// Serve the welcome page with all posts from the database
Route::get('/welcome', function () {
    $posts = Post::with('user')->get();
    return view('welcome', compact('posts'));
})->name('welcome');

// Serve your Hello World page at /helloworld
Route::get('/helloworld', [DisplayHelloWorld::class, 'index'])->name('hello');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
