<?php

use App\Http\Controllers\FerryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FerryController::class, 'home'])->name('home');
Route::get('/welcome', [FerryController::class, 'welcome'])->name('welcome');
Route::get('/login', [FerryController::class, 'loginPage'])->name('login');
Route::post('/login', [FerryController::class, 'login'])->middleware('throttle:10,1');
Route::get('/register', [FerryController::class, 'registerPage'])->name('register');
Route::post('/register', [FerryController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [FerryController::class, 'logout'])->name('logout');
Route::get('/search', [FerryController::class, 'search'])->name('search');
Route::get('/trip/{id}', [FerryController::class, 'detail'])->name('trip');
Route::get('/passengers/{id}', [FerryController::class, 'passengers'])->name('passengers');
Route::post('/checkout', [FerryController::class, 'checkout'])->name('checkout')->middleware('throttle:20,1');
Route::get('/checkout', [FerryController::class, 'review'])->name('review');
Route::post('/confirm', [FerryController::class, 'confirm'])->name('confirm')->middleware('throttle:10,1');
Route::get('/success/{code}', [FerryController::class, 'success'])->name('success');
Route::get('/ticket/{code}', [FerryController::class, 'ticket'])->name('ticket');
Route::get('/history', [FerryController::class, 'history'])->name('history');
Route::get('/profile', [FerryController::class, 'profile'])->name('profile');
