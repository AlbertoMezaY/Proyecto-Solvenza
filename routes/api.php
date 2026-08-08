<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RutaCampoController;
use App\Http\Controllers\Api\VisitaCampoController;
use App\Http\Controllers\Api\DeudorController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Sin autenticación)
|--------------------------------------------------------------------------
*/
// RF-11: Inicio de sesión seguro para el notificador
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (Requieren Token de Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Cerrar sesión e inactivar token activo
    Route::post('/logout', [AuthController::class, 'logout']);

    // Obtener datos del perfil del usuario autenticado (solo lectura)
    Route::get('/perfil', [AuthController::class, 'perfil']);

    // RF-01 / RF-06: Obtener la ruta del día asignada al notificador logueado
    Route::get('/ruta-diaria', [RutaCampoController::class, 'obtenerRutaDiaria']);

    // RF-15: Ver detalle completo, saldo y direcciones de un deudor específico
    Route::get('/deudores/{id}', [DeudorController::class, 'obtenerDetalle']);

    // --------------------------------------------------------------------
    // ✅ CORREGIDO: Se añade '/registrar' para coincidir con Retrofit en Android
    // --------------------------------------------------------------------
    Route::post('/visitas/registrar', [VisitaCampoController::class, 'registrarVisita']);

    // Consultar historial general de visitas registradas
    Route::get('/visitas', [VisitaCampoController::class, 'obtenerVisitas']);

    // Editar/Actualizar una visita existente por ID
    Route::put('/visitas/{id}', [VisitaCampoController::class, 'actualizarVisita']);

    // RF-04: Sincronización masiva desde la app móvil (modo offline)
    Route::post('/visitas/sincronizar-masivo', [VisitaCampoController::class, 'sincronizarMasivo']);

});