<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\OwnersController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OwnersController::class, 'index']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('owners', OwnersController::class);
Route::resource('cars', CarController::class);
