<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\FormadorController;
use App\Http\Controllers\JornadaController;
use App\Http\Controllers\PartidoController;
use App\Http\Controllers\PronosticoController;
use App\Http\Controllers\VistasController;
use App\Http\Controllers\PuntosController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;
use Wave\Facades\Wave;

// Authentication routes
Auth::routes();

// Voyager Admin routes
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
    Route::get('/formador', [
        FormadorController::class,
        'index',
    ])->name('voyager.formador');

    Route::post('/formador/generar', [
        FormadorController::class,
        'generar',
    ])->name('voyager.formador.generar');

    Route::get(
        'torneos/{torneo}/partidos/crear',
        [PartidoController::class, 'create']
    )->name('admin.torneos.partidos.create');
    Route::post(
        'torneos/{torneo}/partidos',
        [PartidoController::class, 'store']
    )->name('admin.torneos.partidos.store');

    Route::get(
        'partidos/{partido}/eventos',
        [PartidoController::class, 'eventos']
    )->name('admin.partidos.eventos');

    Route::get('torneos/{torneo}/jornadas', [
        JornadaController::class,
        'index',
    ])->name('admin.torneos.jornadas.index');

    Route::post('torneos/{torneo}/jornadas', [
        JornadaController::class,
        'store',
    ])->name('admin.torneos.jornadas.store');

    Route::post('jornadas/{jornada}/activar', [
        JornadaController::class,
        'activar',
    ])->name('admin.jornadas.activar');

    Route::post('jornadas/{jornada}/cerrar', [
        JornadaController::class,
        'cerrar',
    ])->name('admin.jornadas.cerrar');

    Route::get('jornadas/{jornada}/ruleta', [
        JornadaController::class,
        'ruleta',
    ])->name('admin.jornadas.ruleta');

    Route::post('jornadas/{jornada}/ruleta/girar', [
        JornadaController::class,
        'girar',
    ])->name('admin.jornadas.girar');

    // Administración de puntos
Route::get('puntos', [
    PuntosController::class,
    'index'
])->name('admin.puntos.index');

Route::post('puntos/{usuario}/asignar', [
    PuntosController::class,
    'asignar'
])->name('admin.puntos.asignar');

Route::get('puntos/{usuario}/historial', [
    PuntosController::class,
    'historial'
])->name('admin.puntos.historial');

});
Route::get('settings/escuelas/{id}', [VistasController::class, 'escuela'])
    ->name('escuela.detalle');
Route::get('/torneos/{slug}', [VistasController::class, 'torneo'])
    ->name('torneo.detalle');

// Wave routes
Wave::routes();
Route::post('/formador/guardar', [
    FormadorController::class,
    'guardar',
])->name('formador.guardar');
route::get('/equipos/{id}/jugadores', [VistasController::class, 'equipo_jugadores'])
    ->name('equipo.jugadores');

Route::get('/marcador/{partido}', [VistasController::class, 'partidolive'])
    ->name('marcador.publico');
Route::get('/pronosticos/{jornada}', [
    PronosticoController::class,
    'show',
])->name('pronosticos.show');

Route::post('/pronosticos/{jornada}', [
    PronosticoController::class,
    'store',
])->name('pronosticos.store');

Route::group(['middleware' => 'wave'], function () {
    Route::get('dashboard', [PronosticoController::class, 'index'])->name('wave.dashboard');
});
