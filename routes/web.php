<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/connexion', [UserController::class, 'login_form'])->name('connexion');
Route::post('/connexion', [UserController::class, 'login'])->name('login');

Route::get('/inscription', [UserController::class, 'create'])->name('inscription');
Route::post('/inscription', [UserController::class, 'store'])->name('inscription.post');

Route::group([
    'middleware' => 'auth',
], function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});


