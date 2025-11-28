<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

// Public Routes (No Login Required)
Route::get('/home', [PostController::class, 'publicIndex'])->name('home');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('posts.show');

//show registration form
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
//handle registration form submission
Route::post('register', [AuthController::class, 'register'])->name('register.post');
//email verification
Route::get('verify-email/{token}', [AuthController::class, 'verifyEmail'])->name('verify.email');
//show login form
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
//handle login form submission
Route::post('login', [AuthController::class, 'login'])->name('login.post');
//handle logout
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

//user profile routes
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Password Reset Routes
Route::middleware('guest')->group(function () {
    //request reset link
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    //reset password form
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

//change password routes
Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

//admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/posts', [AdminController::class, 'posts'])->name('admin.posts');
    Route::delete('/posts/{post}', [AdminController::class, 'deletePost'])->name('admin.posts.delete');
    Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleAdmin'])->name('admin.users.toggle');
    Route::patch('/posts/{post}/toggle', [AdminController::class, 'togglePostVisibility'])->name('admin.posts.toggle');
});
});