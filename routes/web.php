<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register' , [RegisterController::class, 'create'])
->name('register')
->middleware('guest');

Route::post('/register', [RegisterController::class, 'store'])
->name('register.store')
->middleware('guest');

Route::get('/login', [LoginController::class ,'create'])
->name('login')->middleware('guest');

Route::post('/login', [LoginController::class, 'store'])
->name('login.store')->middleware('guest');

Route::post('/logout', LogoutController::class)->name('logout')->middleware('auth');

Route::get('/dashboard', DashboardController::class)->name('dashboard')->middleware('auth');