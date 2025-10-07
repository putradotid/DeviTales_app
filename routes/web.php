<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;

Route::get('/test', function () {
    return view('welcome');
});

Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/author', [AuthorController::class, 'index'])->name('author');
// Route::get('/about', [Controller::class, 'index'])->name('about');
Route::get('/about', function () {
    return view('about');
});

Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::get('/post/{id}', [PostController::class, 'show'])->name('post.show');

// Authentication Routes
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.process');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/post', [PostController::class, 'create'])->name('post.create');
    Route::post('/post', [PostController::class, 'store'])->name('post.store');
    Route::post('/comment/{postId}', [CommentController::class, 'store'])->name('comment.store');
    Route::post('/like/{postId}', [LikeController::class, 'toggle'])->name('like.toggle');
});

Route::middleware(['auth'])->group(function () {
    // Menampilkan form profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Update data profil
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Hapus akun
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});