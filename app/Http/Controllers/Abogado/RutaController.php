<?php

namespace App\Http\Controllers\Abogado;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Deudor;

class RutaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Obtenemos la información de la ruta y documento para cada cuenta
        $subqueryDetalle = DB::table('detalle_rutas')
            ->join('rutas_diarias', 'detalle_rutas.ID_Ruta', '=', 'rutas_diarias.ID_Ruta')
            ->leftJoin('acuerdos_quita', 'detalle_rutas.ID_Quita', '=', 'acuerdos_quita.ID_Quita')
            ->leftJoin('usuarios', 'rutas_diarias.ID_Usuario_Campo', '=', 'usuarios.ID_Usuario')
            ->select(
                'detalle_rutas.ID_Cuenta',
                'detalle_rutas.Comentarios as ruta_comentarios',
                'rutas_diarias.ID_Usuario_Campo',
                'usuarios.Nombre as gestor_campo',
                'acuerdos_quita.Monto_Descuento as quita_monto',
                'acuerdos_quita.Archivo_Carta_Convenio as ruta_documento'
            )
            ->whereIn('detalle_rutas.ID_Detalle', function($query) {
                $query->select(DB::raw('MAX(ID_Detalle)'))
                      ->from('detalle_rutas')
                      ->groupBy('ID_Cuenta');
            });

        // 2. Obtenemos los topes máximos y mínimos de las quitas
        $subqueryQuitas = DB::table('acuerdos_quita')
            ->select(
                'ID_Cuenta',
                DB::raw('MAX(Monto_Descuento) as quita_maxima'),
                DB::raw('MIN(Monto_Descuento) as quita_minima')
            )
            ->groupBy('ID_Cuenta');

        // 3. Consulta principal cruzando toda la información del deudor
        $query = Deudor::join('cuentas_deuda', 'deudores.ID_Deudor', '=', 'cuentas_deuda.ID_Deudor')
            ->join('catalogo_estatus', 'cuentas_deuda.ID_Estatus', '=', 'catalogo_estatus.ID_Estatus')
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoinSub($subqueryDetalle, 'ruta_info', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'ruta_info.ID_Cuenta');
            })
            ->leftJoinSub($subqueryQuitas, 'quitas_resumen', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas_resumen.ID_Cuenta');
            })
            ->whereIn('catalogo_estatus.ID_Etapa', [2, 3]) // Etapa Domiciliaria y Máxima Presión
            ->select(
                'cuentas_deuda.ID_Cuenta',
                'deudores.Nombre_completo as nombre_completo',
                'deudores.RFC_CURP',
                'deudores.Telefono_Principal',
                'deudores.Correo',
                'direcciones.Calle_Numero',
                'direcciones.Colonia',
                'direcciones.CP',
                'cuentas_deuda.Banco_Origen as banco',
                'cuentas_deuda.Dias_Mora',
                'cuentas_deuda.Numero_Tarjeta',
                'cuentas_deuda.Tipo_Tarjeta',
                DB::raw('(cuentas_deuda.Saldo_Actual + IFNULL(cuentas_deuda.Intereses_Simples, 0) + IFNULL(cuentas_deuda.Intereses_Moratorios, 0)) as deuda_total'),
                'catalogo_estatus.Nombre_Estatus as estado',
                'quitas_resumen.quita_maxima',
                'quitas_resumen.quita_minima',
                'ruta_info.gestor_campo',
                'ruta_info.ruta_comentarios',
                'ruta_info.quita_monto',
                'ruta_info.ruta_documento'
            );

        if ($request->filled('nombre')) {
            $query->where('deudores.Nombre_completo', 'like', '%' . $request->nombre . '%');
        }

        $rutas = $query->get();

        return view('abogado.rutas', compact('rutas'));
    }
}