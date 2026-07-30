<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImportacionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showAuthForm'])->name('login');

// Acciones de Autenticación
Route::post('/register', [AuthController::class, 'register'])->name('register.auth');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ruta original para Gestores u otros roles
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// RUTA: Exclusiva para el Administrador General
Route::get('/administrador-general', function () {
    return view('admin.dashboard_admin_gen');
})->middleware('auth')->name('admin.dashboard');

// RUTA GET: Módulo de Importación de Cartera (Excel) - Vista Inicial
Route::get('/administrador-general/importar', function () {
    return view('admin.importar_cartera');
})->middleware('auth')->name('admin.importar');

// NUEVA RUTA POST: Para leer el Excel y mostrar la tabla (Paso 1)
Route::post('/administrador-general/previsualizar', [ImportacionController::class, 'previsualizar'])->middleware('auth')->name('admin.importar.previsualizar');

// NUEVA RUTA POST: Para guardar en la BD definitivamente (Paso 2)
Route::post('/administrador-general/procesar', [ImportacionController::class, 'procesar'])->middleware('auth')->name('admin.importar.procesar');