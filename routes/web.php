<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\TaxonomyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/nosotros', [HomeController::class, 'about'])->name('about');
Route::get('/galeria', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/noticias', [PostController::class, 'index'])->name('posts.index');
Route::get('/noticias/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/agenda', [EventController::class, 'index'])->name('events.index');
Route::post('/contacto', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/acceso', [LoginController::class, 'create'])->name('login');
Route::post('/acceso', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
Route::post('/salir', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('noticias', AdminPostController::class)->except('show');
    Route::resource('eventos', AdminEventController::class)->except('show');
    Route::get('mensajes', [MessageController::class, 'index'])->name('messages.index');
    Route::patch('mensajes/{message}', [MessageController::class, 'read'])->name('messages.read');
    Route::get('catalogos', [TaxonomyController::class, 'index'])->name('catalogs.index');
    Route::post('catalogos/{type}', [TaxonomyController::class, 'store'])->name('catalogs.store');
    Route::delete('catalogos/{type}/{id}', [TaxonomyController::class, 'destroy'])->name('catalogs.destroy');
});
