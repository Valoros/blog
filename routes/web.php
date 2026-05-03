<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/registerStore', [AuthController::class, 'store'])->name('storeRegister');
Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin'); 
Route::get('/dashboard', [AuthController::class, 'showDashboard'])->name('showDashboard')->middleware('auth');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/create', [PostController::class, 'showCreate'])->name('showCreate');
Route::post('/create', [PostController::class, 'storePost'])->name('storePost');
Route::get('/index', [PostController::class, 'index'])->name('index');
