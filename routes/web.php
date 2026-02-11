<?php

/**
 * @author Alex Fonta
 * @version 1.0
 */

use App\Http\Controllers\ContactController;
use App\Http\Controllers\WhereWeAreController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\indexController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', IndexController::class)->name('index');
Route::get('/location', [WhereWeAreController::class, 'index'])->name('location');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'loginForm'])->name('login.form');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    Route::get('/signup', [LoginController::class, 'signupForm'])->name('signup');
    Route::post('/signup', [LoginController::class, 'signup'])->name('login.signup');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/account', [UserController::class, 'account'])->name('account');

    Route::middleware('admin')->group(function () {
        Route::get('/contacts', [ContactController::class, 'list'])->name('contact.list');
    });
});

Route::middleware('auth')->group(function () {
    Route::resource('events', EventController::class);

    Route::post('events/{event}/like', [EventController::class, 'like'])->name('events.like');
    Route::delete('events/{event}/unlike', [EventController::class, 'unlike'])->name('events.unlike');

    Route::middleware('admin')->group(function () {
        Route::get('players/create', [PlayerController::class, 'create'])->name('players.create');
        Route::post('players', [PlayerController::class, 'store'])->name('players.store');
        Route::get('players/{player}/edit', [PlayerController::class, 'edit'])->name('players.edit');
        Route::put('players/{player}', [PlayerController::class, 'update'])->name('players.update');
        Route::delete('players/{player}', [PlayerController::class, 'destroy'])->name('players.destroy');
    });

    Route::get('players', [PlayerController::class, 'index'])->name('players.index');
    Route::get('players/{player}', [PlayerController::class, 'show'])->name('players.show');
});

