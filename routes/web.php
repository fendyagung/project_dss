<?php

use App\Http\Controllers\DesaController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\ParameterController;
use App\Http\Controllers\TopsisController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kriteria');

Route::resource('kriteria', KriteriaController::class)
    ->parameters(['kriteria' => 'kriteria'])
    ->except('show');

Route::resource('parameter', ParameterController::class)
    ->parameters(['parameter' => 'parameter'])
    ->except('show');

Route::resource('desa', DesaController::class)
    ->parameters(['desa' => 'desa'])
    ->except('show');

Route::get('/topsis', [TopsisController::class, 'index'])->name('topsis.index');
