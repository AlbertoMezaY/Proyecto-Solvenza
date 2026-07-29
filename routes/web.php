<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showAuthForm'])->name('login');
use App\Http\Controllers\ImportacionController;

// Módulo de Importación de Cartera (Excel)
Route::get('/administrador-general/importar', function () {
    return view('admin.importar_cartera');
})->middleware('auth')->name('admin.importar');

// NUEVA RUTA POST: Para procesar el archivo subido
Route::post('/administrador-general/importar', [ImportacionController::class, 'importarExcel'])->middleware('auth')->name('admin.importar.procesar');

// Ruta original para Gestores u otros roles
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// NUEVA RUTA: Exclusiva para el Administrador General
Route::get('/administrador-general', function () {
    return view('admin.dashboard_admin_gen');
})->middleware('auth')->name('admin.dashboard');

// NUEVA RUTA: Exclusiva para el Administrador General
Route::get('/administrador-general', function () {
    return view('admin.dashboard_admin_gen');
})->middleware('auth')->name('admin.dashboard');

// NUEVA RUTA: Módulo de Importación de Cartera (Excel)
Route::get('/administrador-general/importar', function () {
    return view('admin.importar_cartera');
})->middleware('auth')->name('admin.importar');

// Acciones
Route::post('/register', [AuthController::class, 'register'])->name('register.auth');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth');

// Ruta para cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');