<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RutaDiaria;
use App\Models\CatalogoEstatus;
use Illuminate\Http\Request;
use Throwable;

class RutaCampoController extends Controller
{
    /**
     * RF-01 / RF-06: Obtiene la ruta de trabajo asignada al gestor de campo y el catálogo de estatus.
     */
    public function obtenerRutaDiaria(Request $request)
    {
        try {
            $idUsuario = $request->user()->ID_Usuario;

            // 1. Catálogo de estatus
            $catalogoEstatus = CatalogoEstatus::select('ID_Estatus', 'Nombre_Estatus', 'ID_Etapa', 'Descripcion_Accion')
                ->get();

            // 2. Buscar la ruta activa
            $ruta = RutaDiaria::with([
                'cuentas.deudor.direcciones', 
                'cuentas.estatus'
            ])
            ->where('ID_Usuario_Campo', $idUsuario)
            ->whereIn('Estado_Ruta', ['En Proceso', 'Pendiente'])
            ->latest('Fecha_Asignacion')
            ->first();

            if (!$ruta) {
                return response()->json([
                    'status'              => 'success',
                    'message'             => 'No tienes una ruta asignada para el día de hoy.',
                    'ruta'                => null,
                    'deudores'            => [],
                    'estatus_disponibles' => $catalogoEstatus
                ], 200);
            }

            // --- OPTIMIZACIÓN: Obtener los montos de descuento de la tabla 'acuerdos_quita' ---
            $idQuitas = $ruta->cuentas->pluck('pivot.ID_Quita')->filter()->unique();
            $quitasMap = \Illuminate\Support\Facades\DB::table('acuerdos_quita')
                ->whereIn('ID_Quita', $idQuitas)
                ->pluck('Monto_Descuento', 'ID_Quita');

            // 3. Mapear las cuentas asociadas
            $deudoresMapeados = $ruta->cuentas->map(function ($cuenta) use ($quitasMap) {
                $deudor = $cuenta->deudor;
                $direccion = $deudor?->direcciones?->first(); 

                $idQuita = $cuenta->pivot?->ID_Quita;
                $montoDescuento = $idQuita ? (float) ($quitasMap[$idQuita] ?? 0.00) : 0.00;

                // --- CÁLCULO DE DEUDA TOTAL ---
                $deudaTotal = (float) $cuenta->Saldo_Actual 
                            + (float) ($cuenta->Intereses_Simples ?? 0) 
                            + (float) ($cuenta->Intereses_Moratorios ?? 0);

                return [
                    'id_detalle'         => $cuenta->pivot?->ID_Detalle,
                    'id_cuenta'          => $cuenta->ID_Cuenta,
                    'id_deudor'          => $deudor?->ID_Deudor,
                    'id_estatus_actual'  => $cuenta->ID_Estatus,
                    'nombre_completo'    => $deudor?->Nombre_Completo ?? 'Sin nombre',
                    'rfc_curp'           => $deudor?->RFC_CURP ?? 'N/A',
                    'telefono_principal' => $deudor?->Telefono_Principal ?? 'N/A',
                    'banco_origen'       => $cuenta->Banco_Origen,
                    'monto_original'     => (float) $cuenta->Monto_Original,
                    
                    // Se envía el resultado de la Deuda Total en la propiedad 'saldo_actual'
                    'saldo_actual'       => $deudaTotal, 
                    
                    'estatus_nombre'     => $cuenta->estatus?->Nombre_Estatus ?? 'Sin estatus',
                    
                    // Datos de la tabla pivote 'detalle_rutas' y 'acuerdos_quita'
                    'orden_visita'       => $cuenta->pivot?->Orden_Visita,
                    'estado_visita'      => $cuenta->pivot?->Estado_Visita ?? 'Pendiente',
                    'id_quita'           => $idQuita,
                    'monto_descuento'    => $montoDescuento,
                    
                    'comentarios'        => $cuenta->pivot?->Comentarios,

                    'direccion'          => $direccion ? [
                        'id_direccion' => $direccion->ID_Direccion,
                        'calle_numero' => $direccion->Calle_Numero,
                        'colonia'      => $direccion->Colonia,
                        'cp'           => $direccion->CP,
                        'latitud'      => $direccion->Latitud ? (float) $direccion->Latitud : null,
                        'longitud'     => $direccion->Longitud ? (float) $direccion->Longitud : null,
                    ] : null
                ];
            });

            return response()->json([
                'status'   => 'success',
                'ruta'     => [
                    'id_ruta'          => $ruta->ID_Ruta,
                    'fecha_asignacion' => $ruta->Fecha_Asignacion,
                    'estado_ruta'      => $ruta->Estado_Ruta,
                ],
                'deudores'            => $deudoresMapeados,
                'estatus_disponibles' => $catalogoEstatus
            ], 200);

        } catch (Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error en el servidor: ' . $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile()
            ], 500);
        }
    }
}