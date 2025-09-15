<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormularioController;

// Ruta de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas para el CRUD del formulario
Route::resource('formulario', FormularioController::class);
