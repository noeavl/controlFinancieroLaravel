<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuincenaController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\DistribucionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('quincenas', QuincenaController::class);
Route::resource('gastos', GastoController::class);
Route::resource('distribuciones', DistribucionController::class)->parameters(['distribuciones' => 'distribucion']);

Route::get('/quincenas/{quincena}/gastos', [GastoController::class, 'gastosByQuincena'])->name('quincenas.gastos');
Route::get('/quincenas/{quincena}/distribuciones', [DistribucionController::class, 'distribucionesByQuincena'])->name('quincenas.distribuciones');
