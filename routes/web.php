<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServicioController::class, 'index'])->name('inicio');
Route::get('/servicios/{servicio}', [ServicioController::class, 'show'])->name('servicios.show');

Route::post('/servicios/{servicio}/citas', [CitaController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('citas.store');
Route::get('/citas/{cita:codigo}', [CitaController::class, 'show'])->name('citas.show');
Route::patch('/citas/{cita:codigo}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])->name('login');
    Route::post('/login', [SesionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');
    Route::patch('/panel/citas/{cita}', [PanelController::class, 'update'])->name('panel.citas.update');
});
