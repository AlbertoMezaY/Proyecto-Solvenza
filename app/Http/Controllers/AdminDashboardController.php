<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaDeuda; 
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // <-- IMPORTANTE AGREGAR PARA LAS FECHAS

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Contar el total de cuentas registradas en la tabla principal
        $totalCuentas = CuentaDeuda::count();

        // 2. Contar cuentas ACTIVAS (excluyendo estatus 14, 15, 16, 17 y 18) y cuentas sin asignar
        $cuentasActivas = CuentaDeuda::whereNotIn('ID_Estatus', [14, 15, 16, 17, 18])->count();
        $cuentasSinAsignar = CuentaDeuda::whereNull('ID_Usuario_Asignado')->count();
        
        // --- Contar cuentas con estatus "En Ruta" (ID 10) ---
        $rutasActivas = CuentaDeuda::where('ID_Estatus', 10)->count();

        // 3. Sumatorias de Quita Máxima y Quita Mínima de TODAS las cuentas
        $totalesQuitas = DB::table('acuerdos_quita') 
            ->selectRaw('SUM(max_monto) as total_maxima, SUM(min_monto) as total_minima')
            ->fromSub(function ($query) {
                $query->selectRaw('MAX(Monto_Descuento) as max_monto, MIN(Monto_Descuento) as min_monto')
                      ->from('acuerdos_quita')
                      ->groupBy('ID_Cuenta');
            }, 'agrupado')
            ->first();

        $sumQuitaMaxima = $totalesQuitas->total_maxima ?? 0;
        $sumQuitaMinima = $totalesQuitas->total_minima ?? 0;

        // --- NUEVAS CONSULTAS: Promesas y Recuperado del Mes a Nivel Global ---
        $mesActual = Carbon::now()->month;
        $anioActual = Carbon::now()->year;

        // Monto Recuperado del Mes (Sumatoria global)
        $montoRecuperadoMes = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->where('cuentas_deuda.ID_Estatus', 18) 
            ->whereMonth('cuentas_deuda.updated_at', $mesActual)
            ->whereYear('cuentas_deuda.updated_at', $anioActual)
            ->sum('promesas_pago.Monto_Acordado');

        // Promesas de Pago del Mes (Conteo global)
        $promesasMes = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->where('cuentas_deuda.ID_Estatus', '!=', 18) 
            ->whereMonth('promesas_pago.Fecha_Limite', $mesActual)
            ->whereYear('promesas_pago.Fecha_Limite', $anioActual)
            ->count();

        // Detalle de las cuentas recuperadas en el mes (Para el Modal en el Admin)
        $subqueryQuitasModal = DB::table('acuerdos_quita')
            ->select('ID_Cuenta', DB::raw('MAX(Monto_Descuento) as quita_maxima'), DB::raw('MIN(Monto_Descuento) as quita_minima'))
            ->groupBy('ID_Cuenta');

        $cuentasRecuperadas = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoinSub($subqueryQuitasModal, 'quitas_resumen', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas_resumen.ID_Cuenta');
            })
            ->where('cuentas_deuda.ID_Estatus', 18)
            ->whereMonth('cuentas_deuda.updated_at', $mesActual)
            ->whereYear('cuentas_deuda.updated_at', $anioActual)
            ->select(
                'promesas_pago.Monto_Acordado',
                'cuentas_deuda.updated_at as fecha_pago',
                'cuentas_deuda.ID_Cuenta',
                'cuentas_deuda.Banco_Origen as banco',
                'deudores.Nombre_Completo',
                'quitas_resumen.quita_maxima'
            )
            ->orderBy('cuentas_deuda.updated_at', 'desc')
            ->get();
        // --- FIN NUEVAS CONSULTAS ---

        // 4. Últimas gestiones
        $ultimasGestiones = CuentaDeuda::with(['usuarioAsignado', 'deudor', 'estatus'])
                                       ->orderBy('updated_at', 'desc')
                                       ->take(3)
                                       ->get();

        // 5. Cartera por Banco
        $carteraPorBanco = CuentaDeuda::selectRaw('cuentas_deuda.Banco_Origen, SUM((quitas_agrupadas.max_monto + quitas_agrupadas.min_monto) / 2) as total_monto')
            ->joinSub(function ($query) {
                $query->selectRaw('ID_Cuenta, MAX(Monto_Descuento) as max_monto, MIN(Monto_Descuento) as min_monto')
                      ->from('acuerdos_quita')
                      ->groupBy('ID_Cuenta');
            }, 'quitas_agrupadas', 'cuentas_deuda.ID_Cuenta', '=', 'quitas_agrupadas.ID_Cuenta')
            ->groupBy('cuentas_deuda.Banco_Origen')
            ->orderByDesc('total_monto')
            ->get();

        $totalMontoOriginal = $carteraPorBanco->sum('total_monto');

        // 6. Top de Cuentas por Cobrar
        $topCuentasPorCobrar = CuentaDeuda::with(['deudor', 'estatus'])
            ->select('cuentas_deuda.*', 'quitas_agrupadas.Quita_Maxima')
            ->joinSub(function ($query) {
                $query->selectRaw('ID_Cuenta, MAX(Monto_Descuento) as Quita_Maxima')
                      ->from('acuerdos_quita')
                      ->groupBy('ID_Cuenta');
            }, 'quitas_agrupadas', 'cuentas_deuda.ID_Cuenta', '=', 'quitas_agrupadas.ID_Cuenta')
            ->orderByDesc('quitas_agrupadas.Quita_Maxima')
            ->take(5)
            ->get();

        // Retornamos la vista pasando todas las variables
        return view('admin.dashboard_admin_gen', compact(
            'totalCuentas', 
            'cuentasActivas', 
            'cuentasSinAsignar', 
            'rutasActivas',
            'sumQuitaMaxima',
            'sumQuitaMinima',
            'ultimasGestiones',
            'carteraPorBanco',
            'totalMontoOriginal',
            'topCuentasPorCobrar',
            'promesasMes',        // NUEVO
            'montoRecuperadoMes', // NUEVO
            'cuentasRecuperadas'  // NUEVO
        ));
    }
}