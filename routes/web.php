<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Project\Kanban;
use App\Livewire\Project\Roadmap;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/connexion', [UserController::class, 'login_form'])->name('connexion');
Route::post('/connexion', [UserController::class, 'login'])->name('login');

Route::get('/inscription', [UserController::class, 'create'])->name('inscription');
Route::post('/inscription', [UserController::class, 'store'])->name('signup');

Route::get('/accessibilite', fn () => view('accessibility'))->name('accessibility');
Route::get('/cgu', fn () => view('cgu'))->name('cgu');
Route::get('/rgpd', fn () => view('rgpd'))->name('rgpd');

Route::group([
    'middleware' => 'auth',
], function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/profile', fn () => view('livewire.user.profile-page'))->name('profile');
    Route::get('/project', fn () => view('livewire.project'))->name('projects');
    Route::get('/projects/{project}/kanban', Kanban::class)->name('projects.kanban');
    Route::get('/projects/{project}/roadmap', Roadmap::class)->name('projects.roadmap');
});


