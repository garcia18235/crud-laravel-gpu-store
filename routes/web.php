<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarjetaGraficaController;
Route::get('/', function () {
    return view('welcome');
});
Route::resource('tarjetas', TarjetaGraficaController::class);
