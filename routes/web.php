<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImportacionController;
use App\Http\Controllers\DelegacionController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\GestionUsuarioController;

// Vista de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// --- ACCIONES DE AUTENTICACIÓN ---
Route::get('/login', [AuthController::class, 'showAuthForm'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register.auth');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- DASHBOARD GENERAL / GESTORES ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// --- MÓDULO ADMINISTRATIVO (SOLVENZA) ---

// 1. Panel de Control General (Dashboard Admin)
Route::get('/administrador-general', [AdminDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');

// 2. Módulo de Importación de Cartera (Excel)
Route::get('/administrador-general/importar', function () {
    return view('admin.importar_cartera');
})->middleware('auth')->name('admin.importar');

Route::post('/administrador-general/previsualizar', [ImportacionController::class, 'previsualizar'])
    ->middleware('auth')
    ->name('admin.importar.previsualizar');

Route::post('/administrador-general/procesar', [ImportacionController::class, 'procesar'])
    ->middleware('auth')
    ->name('admin.importar.procesar');

// 3. Módulo de Delegación de Carteras (Asignación a abogados/gestores)
Route::get('/administrador-general/delegacion-carteras', [DelegacionController::class, 'index'])
    ->middleware('auth')
    ->name('admin.delegacion');

// Ruta POST para cuando le den clic al botón "Asignar Cartera"
Route::post('/administrador-general/delegacion-carteras/asignar', [DelegacionController::class, 'asignarMasivo'])
    ->middleware('auth')
    ->name('admin.delegacion.asignar');

// 4. Directorio General de Deudores 
Route::get('/administrador-general/gestion-deudores', function () {
    return view('admin.gestion_deudores'); 
})->middleware('auth')->name('admin.gestion_deudores');

// 5. Gestión de Usuarios (Directorio de Personal)
Route::get('/administrador-general/usuarios', [GestionUsuarioController::class, 'index'])
    ->middleware('auth')
    ->name('admin.usuarios');

// Ruta POST para guardar el nuevo usuario
Route::post('/administrador-general/usuarios/guardar', [GestionUsuarioController::class, 'store'])
    ->middleware('auth')
    ->name('admin.usuarios.store');

// Ruta PUT para actualizar usuario
Route::put('/administrador-general/usuarios/actualizar/{id}', [GestionUsuarioController::class, 'update'])
    ->middleware('auth')
    ->name('admin.usuarios.update');

// Ruta DELETE para eliminar usuario
Route::delete('/administrador-general/usuarios/eliminar/{id}', [GestionUsuarioController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.usuarios.destroy');