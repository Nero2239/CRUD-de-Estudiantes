<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CarreraController;

Route::get('/', function () {
    return view('welcome');
});

// Las funciones 'resource' actúan como la fuente única de rutas para el CRUD
Route::resource('estudiantes', EstudianteController::class);
Route::resource('carreras', CarreraController::class);

Route::redirect('/dashboard', '/estudiantes');
