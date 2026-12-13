<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublishController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});
Route::get('page2', function () {
    return view('page2');
});
Route::get('home', function () {
    return view('Home');
});
Route::get('/',   [HomeController::class, 'index'])->name('home');

// Publish with us
Route::get('/publish',        [PublishController::class, 'show'])->name('publish');
Route::post('/publish',       [PublishController::class, 'store'])->name('publish.store');
Route::post('/publish/login', [PublishController::class, 'login'])->name('publish.login');