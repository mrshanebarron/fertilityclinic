<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\BlogController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/consultations', [HomeController::class, 'consultations'])->name('consultations');
Route::get('/ivf-in-greece', [HomeController::class, 'ivf'])->name('ivf');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');

Route::get('/book', [BookController::class, 'index'])->name('book');
Route::get('/book/resources', [BookController::class, 'resources'])->name('book.resources');
Route::get('/book/bonus', [BookController::class, 'bonus'])->name('book.bonus');

Route::get('/safari-app', [AppController::class, 'index'])->name('app');
Route::get('/safari-app/premium', [AppController::class, 'premium'])->name('app.premium');

Route::get('/resources', [BlogController::class, 'index'])->name('blog.index');
Route::get('/resources/{slug}', [BlogController::class, 'show'])->name('blog.show');
