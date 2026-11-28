<?php

use App\Http\Controllers\Api\IncidenteApiController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidenteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\VerificarRol;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTAS DE CIVICAI
|--------------------------------------------------------------------------
| Cada ruta une una URL con un método de un controlador.
| VerificarRol::class            → exige sesión iniciada y usuario Activo.
| VerificarRol::class.':Rol'     → además exige ese rol.
*/

// Página principal: al panel si hay sesión, si no al login
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// ---------- Públicas ----------
Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
Route::post('/registro', [AuthController::class, 'registrar'])->name('registro.guardar');

// API de inicio de sesión (recibe y responde JSON)
Route::post('/api/login', [LoginController::class, 'login'])->name('api.login');
Route::post('/api/login/google', [LoginController::class, 'google'])->name('api.login.google');

// ---------- Con sesión (todos los roles) ----------
Route::middleware(VerificarRol::class)->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD de incidentes: index, create, store, show, edit, update, destroy
    // (los permisos de cada acción los decide app/Policies/IncidentePolicy.php)
    Route::resource('incidentes', IncidenteController::class)->parameters(['incidentes' => 'incidente']);
    Route::post('/incidentes/{incidente}/observar', [IncidenteController::class, 'observar'])->name('incidentes.observar');

    // API de consulta: incidentes visibles para el usuario, en JSON
    Route::get('/api/incidentes', [IncidenteApiController::class, 'index'])->name('api.incidentes');
});

// ---------- Solo Administrador ----------
Route::middleware(VerificarRol::class . ':Administrador')->group(function () {
    Route::resource('usuarios', UsuarioController::class)->except(['show'])->parameters(['usuarios' => 'usuario']);
});
