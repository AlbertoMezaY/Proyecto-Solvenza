<?php

namespace App\Http\Controllers\Abogado;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PromesaController extends Controller
{
    public function index(Request $request)
    {
        $abogadoId = Auth::id();

        // Subconsulta para los topes máximos y mínimos de las quitas
        $subqueryQuitas = DB::table('acuerdos_quita')
            ->select(
                'ID_Cuenta',
                DB::raw('MAX(Monto_Descuento) as quita_maxima'),
                DB::raw('MIN(Monto_Descuento) as quita_minima')
            )
            ->groupBy('ID_Cuenta');

        // Subconsulta para traer el último comentario de la gestión
        $subqueryComentarios = DB::table('historial_gestiones as h1')
            ->select('h1.ID_Cuenta', 'h1.comentarios as ultimo_comentario')
            ->whereRaw('h1.ID_Gestion = (SELECT MAX(h2.ID_Gestion) FROM historial_gestiones as h2 WHERE h2.ID_Cuenta = h1.ID_Cuenta)');

        // Cruzamos toda la información necesaria
        $query = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoin('usuarios', 'cuentas_deuda.ID_Usuario_Asignado', '=', 'usuarios.ID_Usuario')
            ->leftJoin('acuerdos_quita', 'promesas_pago.ID_Quita', '=', 'acuerdos_quita.ID_Quita')
            ->leftJoinSub($subqueryQuitas, 'quitas_resumen', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas_resumen.ID_Cuenta');
            })
            ->leftJoinSub($subqueryComentarios, 'comentarios_historial', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'comentarios_historial.ID_Cuenta');
            })
            ->select(
                'promesas_pago.ID_Cuenta',
                'promesas_pago.Monto_Acordado',
                'promesas_pago.Fecha_Limite',
                'deudores.Nombre_completo',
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
                'usuarios.Nombre as usuario_gestor',
                'acuerdos_quita.Monto_Descuento as quita_monto',
                'acuerdos_quita.Archivo_Carta_Convenio as documento',
                'quitas_resumen.quita_maxima',
                'quitas_resumen.quita_minima',
                'comentarios_historial.ultimo_comentario'
            )
            // LÓGICA DE VISIBILIDAD ACTUALIZADA: Muestra si estás asignado O si has gestionado la cuenta antes
            ->where(function ($q) use ($abogadoId) {
                $q->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
                  ->orWhereExists(function ($sub) use ($abogadoId) {
                      $sub->select(DB::raw(1))
                          ->from('historial_gestiones')
                          ->whereColumn('historial_gestiones.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
                          ->where('historial_gestiones.ID_Usuario', $abogadoId);
                  });
            })
            ->where('cuentas_deuda.ID_Estatus', '!=', 18); // Ocultar pagadas

        // Barra de búsqueda por nombre
        if ($request->filled('nombre')) {
            $query->where('deudores.Nombre_completo', 'like', '%' . $request->nombre . '%');
        }

        // Ordenamos para ver las fechas de pago más próximas primero
        $promesas = $query->orderBy('promesas_pago.Fecha_Limite', 'asc')->get();

        return view('abogado.promesas', compact('promesas'));
    }

    public function marcarPagada(Request $request, $idCuenta)
    {
        try {
            DB::beginTransaction();

            $cuenta = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            $estatusInicial = $cuenta ? $cuenta->ID_Estatus : null;

            // 1. Actualizar cuenta a Pagada (ID 18) y dejar saldos en 0
            DB::table('cuentas_deuda')
                ->where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Estatus' => 18,
                    'Estatus_Descripcion' => 'Cuenta Pagada',
                    'Saldo_Actual' => 0,
                    'Saldo_Vencido' => 0,
                    'Intereses_Simples' => 0,
                    'Intereses_Moratorios' => 0,
                    'updated_at' => now()
                ]);

            // 2. Registrar en historial de gestiones
            DB::table('historial_gestiones')->insert([
                'ID_Cuenta' => $idCuenta,
                'ID_Usuario' => Auth::id(),
                'Fecha_Hora' => now(),
                'Tipo_Contacto' => 'Liquidación',
                'comentarios' => 'El cliente cumplió con la promesa de pago. Cuenta liquidada.',
                'id_estatus_inicial' => $estatusInicial,
                'id_estatus_final' => 18,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return redirect()->route('abogado.promesas')->with('success', '¡El pago se ha registrado correctamente! La cuenta ha sido liquidada.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('abogado.promesas')->with('error', 'Ocurrió un error al procesar el pago: ' . $e->getMessage());
        }
    }

    public function marcarIncumplida(Request $request, $idCuenta)
    {
        try {
            DB::beginTransaction();

            $cuenta = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            $estatusInicial = $cuenta ? $cuenta->ID_Estatus : null;

            $estatusRota = DB::table('catalogo_estatus')->where('Nombre_Estatus', 'Promesa Rota')->first();
            
            if (!$estatusRota) {
                throw new \Exception("El estatus 'Promesa Rota' no está configurado en el catálogo.");
            }

            // 1. Actualizar estatus a Promesa Rota
            DB::table('cuentas_deuda')
                ->where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Estatus' => $estatusRota->ID_Estatus,
                    'Estatus_Descripcion' => 'Promesa Rota',
                    'updated_at' => now()
                ]);

            // 2. Eliminar la promesa activa de la tabla
            DB::table('promesas_pago')->where('ID_Cuenta', $idCuenta)->delete();

            // 3. Registrar en historial
            DB::table('historial_gestiones')->insert([
                'ID_Cuenta' => $idCuenta,
                'ID_Usuario' => Auth::id(),
                'Fecha_Hora' => now(),
                'Tipo_Contacto' => 'Gestión General',
                'comentarios' => 'El cliente no cumplió con el acuerdo en la fecha establecida. Se marca como Promesa Rota.',
                'id_estatus_inicial' => $estatusInicial,
                'id_estatus_final' => $estatusRota->ID_Estatus,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return redirect()->route('abogado.promesas')->with('error', 'La promesa se ha marcado como incumplida. El estatus de la cuenta cambió a "Promesa Rota".');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('abogado.promesas')->with('error', 'Ocurrió un error al procesar el incumplimiento: ' . $e->getMessage());
        }
    }
}