<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\GuestPageController;
use App\Http\Controllers\MemberDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestPageController::class, 'home'])->name('home');
Route::get('/profile', [GuestPageController::class, 'profil'])->name('profil');
Route::get('/gallery', [GuestPageController::class, 'galery'])->name('galery');
Route::get('/contact', [GuestPageController::class, 'contact'])->name('contact');
Route::post('/contactus', [GuestPageController::class, 'submitContact'])->name('contact.submit');

Route::get('/login', [GuestPageController::class, 'showLogin'])->name('login');
Route::post('/login', [GuestPageController::class, 'submitLogin'])->name('login.submit');

Route::get('/register', [GuestPageController::class, 'showRegister'])->name('register');
Route::post('/register', [GuestPageController::class, 'submitRegister'])->name('register.submit');

Route::get('/forgot-password', [GuestPageController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [GuestPageController::class, 'resetPassword'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::put('/dashboard/profile', [MemberDashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::post('/logout', [MemberDashboardController::class, 'logout'])->name('logout');

    // CRUD Karya Galeri
    Route::post('/dashboard/gallery', [MemberDashboardController::class, 'storeProject'])->name('dashboard.gallery.store');
    Route::put('/dashboard/gallery/{project}', [MemberDashboardController::class, 'updateProject'])->name('dashboard.gallery.update');
    Route::delete('/dashboard/gallery/{project}', [MemberDashboardController::class, 'destroyProject'])->name('dashboard.gallery.destroy');

    // CRUD Artikel
    Route::post('/dashboard/articles', [MemberDashboardController::class, 'storeArticle'])->name('dashboard.articles.store');
    Route::put('/dashboard/articles/{article}', [MemberDashboardController::class, 'updateArticle'])->name('dashboard.articles.update');
    Route::delete('/dashboard/articles/{article}', [MemberDashboardController::class, 'destroyArticle'])->name('dashboard.articles.destroy');

    // CRUD User (khusus admin)
    Route::post('/dashboard/users', [AdminDashboardController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/dashboard/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/dashboard/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('admin.users.destroy');

    // CRUD Balasan Pesan Contact Us (khusus admin)
    Route::put('/dashboard/messages/{message}/reply', [AdminDashboardController::class, 'replyMessage'])
        ->name('dashboard.messages.reply');
    Route::delete('/dashboard/messages/{message}/reply', [AdminDashboardController::class, 'destroyReply'])
        ->name('dashboard.messages.reply.destroy');
});