<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RutaDiaria;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Throwable;

class RutaCampoController extends Controller
{
    /**
     * RF-01 / RF-06: Obtiene la ruta de trabajo asignada al notificador logueado para el día actual.
     */
    public function obtenerRutaDiaria(Request $request)
    {
        try {
            $idUsuario = $request->user()->ID_Usuario;

            // 1. Buscar la ruta activa "En Proceso"
            $ruta = RutaDiaria::with([
                'cuentas.deudor.direcciones', 
                'cuentas.estatus'
            ])
            ->where('ID_Usuario_Campo', $idUsuario)
            ->where('Estado_Ruta', 'En Proceso')
            ->latest('Fecha_Asignacion')
            ->first();

            if (!$ruta) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'No tienes una ruta asignada para el día de hoy.',
                    'data'    => null
                ], 200);
            }

            // 2. Mapear las cuentas usando navegación segura (?->)
            $deudoresMapeados = $ruta->cuentas->map(function ($cuenta) {
                $deudor = $cuenta->deudor;
                // Prevenimos que truene si la colección de direcciones no existe o está vacía
                $direccion = $deudor?->direcciones?->first(); 

                return [
                    'id_cuenta'          => $cuenta->ID_Cuenta,
                    'id_deudor'          => $deudor?->ID_Deudor,
                    'nombre_completo'    => $deudor?->Nombre_Completo ?? 'Sin nombre',
                    'rfc_curp'           => $deudor?->RFC_CURP ?? 'N/A',
                    'telefono_principal' => $deudor?->Telefono_Principal ?? 'N/A',
                    'banco_origen'       => $cuenta->Banco_Origen,
                    'monto_original'     => (float) $cuenta->Monto_Original,
                    'saldo_actual'       => (float) $cuenta->Saldo_Actual,
                    // Uso seguro del operador ?-> para el estatus de la cuenta
                    'estatus'            => $cuenta->estatus?->Nombre_Estatus ?? 'Sin estatus',
                    
                    // Campos de la tabla pivote 'detalle_rutas'
                    'orden_visita'       => $cuenta->pivot?->Orden_Visita,
                    'estado_visita'      => $cuenta->pivot?->Estado_Visita ?? 'Pendiente',

                    // Mapeo seguro de la dirección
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
                'deudores' => $deudoresMapeados
            ], 200);

        } catch (Throwable $e) {
            // Esto evita que responda HTML con Error 500 y en su lugar entrega el mensaje exacto en JSON
            return response()->json([
                'status'  => 'error',
                'message' => 'Error en el servidor: ' . $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile()
            ], 500);
        }
    }
}