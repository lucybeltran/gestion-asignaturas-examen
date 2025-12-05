<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;

// Ruta para ver el listado de asignaturas en JSON
Route::get('/asignaturas/listar', [AsignaturaController::class, 'listar']); 

// Ruta para crear una nueva asignatura mediante POST
Route::post('/asignaturas/crear', [AsignaturaController::class, 'crear']);  

// Ruta para mostrar la vista Blade con todas las asignaturas
Route::get('/asignaturas', [AsignaturaController::class, 'vista']);
