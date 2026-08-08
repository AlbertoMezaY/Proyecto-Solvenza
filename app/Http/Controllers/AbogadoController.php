<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\CuentaDeuda; 
use Carbon\Carbon;

class AbogadoController extends Controller
{
    // Vista de Inicio (Dashboard)
    public function index()
    {
        $abogadoId = Auth::id();
        $mesActual = Carbon::now()->month;
        $anioActual = Carbon::now()->year;
        $hoy = Carbon::today();

        // 1. Total de Cuentas (Excluyendo las cuentas pagadas - ID 18)
        $totalCuentas = DB::table('cuentas_deuda')
            ->where('ID_Usuario_Asignado', $abogadoId)
            ->whereNotIn('ID_Estatus', [18])
            ->count();
            
        // 2. Cuentas Pendientes de Gestión Hoy
        $cuentasGestionadasHoy = DB::table('historial_gestiones')
            ->where('ID_Usuario', $abogadoId)
            ->whereDate('Fecha_Hora', $hoy)
            ->pluck('ID_Cuenta');

        $pendientesHoy = DB::table('cuentas_deuda')
            ->where('ID_Usuario_Asignado', $abogadoId)
            ->whereNotIn('ID_Estatus', [14, 15, 16, 17, 18]) 
            ->whereNotIn('ID_Cuenta', $cuentasGestionadasHoy)
            ->count();
        
        // 3. Monto Recuperado del Mes 
        $montoRecuperadoMes = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
            ->where('cuentas_deuda.ID_Estatus', 18) 
            ->whereMonth('cuentas_deuda.updated_at', $mesActual)
            ->whereYear('cuentas_deuda.updated_at', $anioActual)
            ->sum('promesas_pago.Monto_Acordado');

        // 4. Promesas de Pago del Mes
        $promesasMes = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
            ->where('cuentas_deuda.ID_Estatus', '!=', 18) 
            ->whereMonth('promesas_pago.Fecha_Limite', $mesActual)
            ->whereYear('promesas_pago.Fecha_Limite', $anioActual)
            ->count();

        // 5 y 6. Total Quita Máxima y Quita Mínima de la cartera del Abogado
        $subqueryQuitasTotal = DB::table('acuerdos_quita')
            ->select('ID_Cuenta', DB::raw('MAX(Monto_Descuento) as quita_maxima'), DB::raw('MIN(Monto_Descuento) as quita_minima'))
            ->groupBy('ID_Cuenta');

        $totalesQuitas = DB::table('cuentas_deuda')
            ->leftJoinSub($subqueryQuitasTotal, 'quitas', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas.ID_Cuenta');
            })
            ->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
            ->whereNotIn('cuentas_deuda.ID_Estatus', [18]) 
            ->select(
                DB::raw('SUM(quitas.quita_maxima) as suma_maxima'),
                DB::raw('SUM(quitas.quita_minima) as suma_minima')
            )->first();

        $totalQuitaMaxima = $totalesQuitas->suma_maxima ?? 0;
        $totalQuitaMinima = $totalesQuitas->suma_minima ?? 0;

        // 7. Cuentas Prioritarias por Gestionar (Límite 5)
        $cuentasPrioritarias = DB::table('cuentas_deuda')
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->join('catalogo_estatus', 'cuentas_deuda.ID_Estatus', '=', 'catalogo_estatus.ID_Estatus')
            ->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
            ->whereIn('cuentas_deuda.ID_Estatus', [1, 2, 3, 4, 6, 11])
            ->select(
                'cuentas_deuda.ID_Cuenta',
                'deudores.Nombre_Completo',
                'catalogo_estatus.Nombre_Estatus',
                'cuentas_deuda.Dias_Mora',
                'cuentas_deuda.Saldo_Actual'
            )
            ->orderBy('cuentas_deuda.Dias_Mora', 'desc') 
            ->take(5)
            ->get();

        // 8. Detalle de las cuentas recuperadas en el mes (Para el Modal)
        $subqueryQuitas = DB::table('acuerdos_quita')
            ->select('ID_Cuenta', DB::raw('MAX(Monto_Descuento) as quita_maxima'), DB::raw('MIN(Monto_Descuento) as quita_minima'))
            ->groupBy('ID_Cuenta');

        $cuentasRecuperadas = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoinSub($subqueryQuitas, 'quitas_resumen', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas_resumen.ID_Cuenta');
            })
            ->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
            ->where('cuentas_deuda.ID_Estatus', 18)
            ->whereMonth('cuentas_deuda.updated_at', $mesActual)
            ->whereYear('cuentas_deuda.updated_at', $anioActual)
            ->select(
                'promesas_pago.Monto_Acordado',
                'cuentas_deuda.updated_at as fecha_pago',
                'cuentas_deuda.ID_Cuenta',
                'cuentas_deuda.Banco_Origen as banco',
                'cuentas_deuda.Dias_Mora',
                'cuentas_deuda.Numero_Tarjeta',
                'cuentas_deuda.Tipo_Tarjeta',
                'deudores.Nombre_Completo',
                'deudores.RFC_CURP',
                'deudores.Telefono_Principal',
                'deudores.Correo',
                'direcciones.Calle_Numero',
                'direcciones.Colonia',
                'direcciones.CP',
                'quitas_resumen.quita_maxima',
                'quitas_resumen.quita_minima'
            )
            ->orderBy('cuentas_deuda.updated_at', 'desc')
            ->get();

        return view('abogado.dashboard', compact(
            'totalCuentas', 
            'pendientesHoy',
            'montoRecuperadoMes', 
            'promesasMes', 
            'totalQuitaMaxima', 
            'totalQuitaMinima', 
            'cuentasRecuperadas',
            'cuentasPrioritarias'
        ));
    }

    public function deudores(Request $request) { 
        return view('abogado.deudores'); 
    }
    public function cuentas() { return view('abogado.cuentas'); }
    public function rutas() { return view('abogado.rutas'); }
}