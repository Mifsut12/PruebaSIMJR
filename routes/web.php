<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoggedUserController;
use App\Http\Controllers\ProyectosController;
use App\Http\Controllers\TareaController;
Route::get('/', function () {
    return view('index');
})->name('Login');

Route::get('/crearUsuario', function () {
    return view('crearUsuario');
});

Route::post('/crearUsuario/registrarUsuario', [UserController::class, 'registrar']);


Route::get('/usuario', [UserController::class, 'consultar']);

Route::get('/usuarioB/', [UserController::class, 'borrar']);

Route::get('/usuarioM/', [UserController::class, 'modificar']);

Route::get('/usuario/{id}', [UserController::class, 'especificar']);

Route::get('/usuarioB/{id}', [UserController::class, 'especificarEliminar']);

Route::get('/usuarioM/{id}', [UserController::class, 'especificarActualizar']);

Route::delete('/usuario/{id}', [UserController::class, 'eliminar']);

Route::get('/login', [UserController::class, 'login']);

Route::get('/menuLogin', [LoggedUserController::class, 'menuLogin']);

Route::post('/menuLogin/logout', [LoggedUserController::class, 'cerrarSesion']);

Route::put('/usuario/{id}', [UserController::class, 'actualizar']);

Route::get('/menuLogin/proyecto', [ProyectosController::class, 'proyecto']);

Route::post('/menuLogin/proyecto', [ProyectosController::class, 'crearProyecto']);

Route::get('/menuLogin/proyectos', [ProyectosController::class, 'proyectos']);

Route::get('/menuLogin/proyectos/{id}', [ProyectosController::class, 'tareas']);

Route::post('/menuLogin/proyectos/tarea', [TareaController::class, 'tarea']);

Route::post('/menuLogin/proyectos/tarea/nueva', [TareaController::class, 'nuevaTarea']);

Route::get('/menuLogin/tareas', [TareaController::class, 'tareasUsuario']);