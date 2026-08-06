<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaDeuda; 
use Illuminate\Support\Facades\DB; // <-- IMPORTANTE AGREGAR ESTO

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Contar el total de cuentas registradas en la tabla principal
        $totalCuentas = CuentaDeuda::count();

        // 2. Contar cuentas con y sin abogado asignado
        $cuentasAsignadas = CuentaDeuda::whereNotNull('ID_Usuario_Asignado')->count();
        $cuentasSinAsignar = CuentaDeuda::whereNull('ID_Usuario_Asignado')->count();
        
        // --- NUEVO: Contar cuentas con estatus "En Ruta" (ID 10) ---
        $rutasActivas = CuentaDeuda::where('ID_Estatus', 10)->count();

        // 3. Sumatorias de Quita Máxima y Quita Mínima de TODAS las cuentas
        $totalesQuitas = DB::table('acuerdos_quita') 
            ->selectRaw('SUM(max_monto) as total_maxima, SUM(min_monto) as total_minima')
            ->fromSub(function ($query) {
                // Actualizado a Monto_Descuento
                $query->selectRaw('MAX(Monto_Descuento) as max_monto, MIN(Monto_Descuento) as min_monto')
                      ->from('acuerdos_quita')
                      ->groupBy('ID_Cuenta');
            }, 'agrupado')
            ->first();

        $sumQuitaMaxima = $totalesQuitas->total_maxima ?? 0;
        $sumQuitaMinima = $totalesQuitas->total_minima ?? 0;

        // 4. Últimas gestiones
        $ultimasGestiones = CuentaDeuda::with(['usuarioAsignado', 'deudor', 'estatus'])
                                       ->orderBy('updated_at', 'desc')
                                       ->take(3)
                                       ->get();

        // 5. Cartera por Banco: Media entre Quita Máxima y Mínima agrupado por banco
        $carteraPorBanco = CuentaDeuda::selectRaw('cuentas_deuda.Banco_Origen, SUM((quitas_agrupadas.max_monto + quitas_agrupadas.min_monto) / 2) as total_monto')
            ->joinSub(function ($query) {
                // Actualizado a Monto_Descuento
                $query->selectRaw('ID_Cuenta, MAX(Monto_Descuento) as max_monto, MIN(Monto_Descuento) as min_monto')
                      ->from('acuerdos_quita')
                      ->groupBy('ID_Cuenta');
            }, 'quitas_agrupadas', 'cuentas_deuda.ID_Cuenta', '=', 'quitas_agrupadas.ID_Cuenta')
            ->groupBy('cuentas_deuda.Banco_Origen')
            ->orderByDesc('total_monto')
            ->get();

        // Calculamos el total general para sacar los porcentajes de las barras
        $totalMontoOriginal = $carteraPorBanco->sum('total_monto');

        // 6. Top de Cuentas por Cobrar (Top 5 por Quita Máxima)
        $topCuentasPorCobrar = CuentaDeuda::with(['deudor', 'estatus'])
            ->select('cuentas_deuda.*', 'quitas_agrupadas.Quita_Maxima')
            ->joinSub(function ($query) {
                // Actualizado a Monto_Descuento
                $query->selectRaw('ID_Cuenta, MAX(Monto_Descuento) as Quita_Maxima')
                      ->from('acuerdos_quita')
                      ->groupBy('ID_Cuenta');
            }, 'quitas_agrupadas', 'cuentas_deuda.ID_Cuenta', '=', 'quitas_agrupadas.ID_Cuenta')
            ->orderByDesc('quitas_agrupadas.Quita_Maxima')
            ->take(5)
            ->get();

        // Retornamos la vista pasando todas las variables INCLUYENDO $rutasActivas
        return view('admin.dashboard_admin_gen', compact(
            'totalCuentas', 
            'cuentasAsignadas', 
            'cuentasSinAsignar', 
            'rutasActivas',
            'sumQuitaMaxima',
            'sumQuitaMinima',
            'ultimasGestiones',
            'carteraPorBanco',
            'totalMontoOriginal',
            'topCuentasPorCobrar'
        ));
    }
}