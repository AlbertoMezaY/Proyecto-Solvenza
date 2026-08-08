<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ImportacionController;
use App\Http\Controllers\DelegacionController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\GestionUsuarioController;
use App\Http\Controllers\GestionDeudoresController;
use App\Http\Controllers\AbogadoController;

// Controladores del Abogado (Dentro de la carpeta Abogado)
use App\Http\Controllers\Abogado\DeudorController as AbogadoDeudorController;
use App\Http\Controllers\Abogado\RutaController as AbogadoRutaController;
use App\Http\Controllers\Abogado\PromesaController as AbogadoPromesaController; 

// Controladores del Administrador apuntando directamente a la raíz de Controllers
use App\Http\Controllers\PromesaController as AdminPromesaController;
use App\Http\Controllers\RutaController as AdminRutaController;

// Vista de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// --- ACCIONES DE AUTENTICACIÓN ---
Route::get('/login', [AuthController::class, 'showAuthForm'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register.auth');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- DASHBOARD GENERAL ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// --- MÓDULO ADMINISTRATIVO (SOLVENZA) ---

// 1. Panel de Control General
Route::get('/administrador-general', [AdminDashboardController::class, 'index'])
    ->middleware('auth')->name('admin.dashboard');

// 2. Módulo de Importación de Cartera
Route::get('/administrador-general/importar', function () {
    return view('admin.importar_cartera');
})->middleware('auth')->name('admin.importar');

// Manejo de Previsualización 
Route::post('/administrador-general/previsualizar', [ImportacionController::class, 'previsualizar'])
    ->middleware('auth')->name('admin.importar.previsualizar');

Route::get('/administrador-general/previsualizar', function () {
    return redirect()->route('admin.importar');
})->middleware('auth');

Route::post('/administrador-general/procesar', [ImportacionController::class, 'procesar'])
    ->middleware('auth')->name('admin.importar.procesar');

// 3. Módulo de Delegación
Route::get('/administrador-general/delegacion-carteras', [DelegacionController::class, 'index'])
    ->middleware('auth')->name('admin.delegacion');
Route::post('/administrador-general/delegacion-carteras/asignar', [DelegacionController::class, 'asignarMasivo'])
    ->middleware('auth')->name('admin.delegacion.asignar');
Route::post('/admin/delegacion/asignar-aleatorio', [DelegacionController::class, 'asignarAleatorio'])
    ->name('admin.delegacion.asignarAleatorio');

// 4. Módulo de Gestión de Deudores
Route::get('/administrador-general/gestion-deudores', [GestionDeudoresController::class, 'index'])
    ->middleware('auth')->name('admin.gestion_deudores');

// NUEVA RUTA PARA EXPORTAR EL HISTORIAL A EXCEL
Route::get('/administrador-general/gestion-deudores/exportar', [GestionDeudoresController::class, 'exportarHistorialExcel'])
    ->middleware('auth')->name('admin.gestion_deudores.exportar');

Route::put('/administrador-general/gestion-deudores/{id}/reasignar', [GestionDeudoresController::class, 'reasignar'])
    ->name('gestion_deudores.reasignar');

// 5. Gestión de Usuarios
Route::get('/administrador-general/usuarios', [GestionUsuarioController::class, 'index'])
    ->middleware('auth')->name('admin.usuarios');
Route::post('/administrador-general/usuarios/guardar', [GestionUsuarioController::class, 'store'])
    ->middleware('auth')->name('admin.usuarios.store');
Route::put('/administrador-general/usuarios/actualizar/{id}', [GestionUsuarioController::class, 'update'])
    ->middleware('auth')->name('admin.usuarios.update');
Route::delete('/administrador-general/usuarios/eliminar/{id}', [GestionUsuarioController::class, 'destroy'])
    ->middleware('auth')->name('admin.usuarios.destroy');

// 6. Nuevas rutas del Administrador (Promesas y Rutas)
Route::prefix('admin')->middleware(['auth'])->group(function () {
    // Promesas de Pago 
    Route::get('/promesas-pago', [AdminPromesaController::class, 'index'])->name('admin.promesas');
    
    // --- CORRECCIÓN: Se ajustaron los nombres de las rutas a .pagada y .incumplida ---
    Route::post('/promesas-pago/{idCuenta}/pagada', [AdminPromesaController::class, 'marcarPagada'])->name('admin.promesas.pagada');
    Route::post('/promesas-pago/{idCuenta}/incumplida', [AdminPromesaController::class, 'marcarIncumplida'])->name('admin.promesas.incumplida');
    
    // Rutas de Campo
    Route::get('/rutas', [AdminRutaController::class, 'index'])->name('admin.rutas');
});

// --- MÓDULO ABOGADO TITULAR ---
Route::middleware(['auth'])->prefix('abogado')->name('abogado.')->group(function () {
    
    // Rutas protegidas para las vistas del abogado
    Route::get('/dashboard', [AbogadoController::class, 'index'])->name('dashboard');
    
    // Rutas de Gestión de Deudores
    Route::get('/deudores', [AbogadoDeudorController::class, 'index'])->name('deudores'); 
    Route::post('/deudores/actualizar/{idCuenta}', [AbogadoDeudorController::class, 'actualizarEstatus'])->name('deudores.actualizar');
    
    // NUEVA RUTA PARA ACTUALIZAR SOLO LOS DATOS DEL CLIENTE
    Route::put('/deudores/actualizar-datos/{idCuenta}', [AbogadoDeudorController::class, 'actualizarDatos'])->name('deudores.actualizar_datos');
    
    // Ruta de Promesas de Pago 
    Route::get('/promesas-pago', [AbogadoPromesaController::class, 'index'])->name('promesas');
    
    // Procesar los pagos e incumplimientos de promesas
    Route::post('/promesas-pago/{idCuenta}/pagar', [AbogadoPromesaController::class, 'marcarPagada'])->name('promesas.pagar');
    Route::post('/promesas-pago/{idCuenta}/incumplir', [AbogadoPromesaController::class, 'marcarIncumplida'])->name('promesas.incumplir');
    
    // Ruta de Rutas de Campo
    Route::get('/rutas', [AbogadoRutaController::class, 'index'])->name('rutas');

    // NUEVA RUTA AGREGADA PARA LA REASIGNACIÓN DE RUTAS
    Route::post('/rutas/reasignar/{idCuenta}', [AbogadoRutaController::class, 'reasignar'])->name('rutas.reasignar');
    
    // NUEVA RUTA AGREGADA PARA LA ASIGNACIÓN A LEGAL DESDE RUTAS
    Route::post('/rutas/legal/{idCuenta}', [AbogadoRutaController::class, 'asignarLegal'])->name('rutas.legal');
    
});