<?php

use App\Http\Controllers\PostController;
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
    Route::get('/add-post', [PostController::class, 'addPost'])->name('addPost');
    Route::post('/create-post', [PostController::class, 'createPost'])->name('createPost');
    Route::get('/posts', [PostController::class, 'getPost'])->name('getPost');
    Route::get('/post/{id}', [PostController::class, 'getPostById'])->name('getPostById');
    Route::put('/posts/edit-post', [PostController::class, 'editPost'])->name('editPost');
    Route::get('/posts/delete/{id}', [PostController::class, 'destroyPost'])->name('destroyPost');

});

Route::get('/home', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');





require __DIR__.'/auth.php';
