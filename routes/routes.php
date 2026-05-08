<?php

use App\Http\Controllers\LibroController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/libros', [LibroController::class, 'libros']);
    Route::get('/libros/crear', [LibroController::class, 'crear']);
    Route::post('/libros/crear', [LibroController::class, 'almacenar']);
    Route::get('/libros/{libro}', [LibroController::class, 'buscar']);
    Route::get('/libros/{libro}/editar', [LibroController::class, 'mostrar_editar']);
    Route::put('/libros/{libro}', [LibroController::class, 'editar_libro']);
    Route::delete('/libros/{libro}', [LibroController::class, 'borrar_libro']);
    Route::get('/libros/{libro}/valoraciones/crear', [LibroController::class, 'crear_valoracion']);
    Route::get('/libros/{libro}/valoraciones', [LibroController::class, 'valoraciones']);
    Route::post('/libros/{libro}/valoraciones', [LibroController::class, 'almacenar_valoracion']);
    Route::get('/libros/{libro}/valoraciones/{valoracion}', [LibroController::class, 'mostrar_valoracion']);

    Route::get("/usuarios", [UserController::class, "usuarios"]);

    Route::get("usuarios/crear", [UserController::class, "crear"]);

    Route::get("/usuarios/{id}", [UserController::class, "buscar"]);

    Route::post("/usuarios/crear", [UserController::class, "almacenar"]);

    Route::get("/usuarios/{id}/editar", [UserController::class, "mostrar_editar"]);

    Route::put("/usuarios/{id}", [UserController::class, "editar_usuario"]);

    Route::delete('/usuarios/{id}', [UserController::class, "borrar_usuario"]);
});