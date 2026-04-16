<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\JugadoresController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartidosController;
use App\Http\Controllers\EquiposController;
use App\Http\Controllers\EstadiosController;
use App\Http\Controllers\GolesController;
use App\Http\Controllers\AmonestacionesController;
use App\Http\Controllers\ParticipacionesController;
use App\Http\Controllers\DirectivosController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

/* CRUDs */
Route::resource('jugadores', JugadoresController::class);
Route::resource('partidos', PartidosController::class);
Route::resource('equipos', EquiposController::class);
Route::resource('estadios', EstadiosController::class);
Route::resource('goles', GolesController::class);
Route::resource('amonestaciones', AmonestacionesController::class);
Route::resource('participaciones', ParticipacionesController::class);
Route::resource('directivos', DirectivosController::class);

/* Extra */
Route::get('/equipos/{id}/logo', [EquiposController::class, 'getLogo'])->name('equipos.logo');