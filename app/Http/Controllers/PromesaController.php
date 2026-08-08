<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PromesaController extends Controller
{
    public function index(Request $request)
    {
        // Subconsulta para extraer los límites de quitas basados en los porcentajes guardados[cite: 2]
        $subqueryQuitas = DB::table('acuerdos_quita')
            ->select(
                'ID_Cuenta',
                DB::raw('MAX(Porcentaje) as porcentaje_maximo'),
                DB::raw('MIN(Porcentaje) as porcentaje_minimo'),
                DB::raw('MIN(Monto_Descuento) as pago_minimo'), // Mayor % descuento = Menor monto a pagar[cite: 2]
                DB::raw('MAX(Monto_Descuento) as pago_maximo')  // Menor % descuento = Mayor monto a pagar[cite: 2]
            )
            ->groupBy('ID_Cuenta');

        // Subconsulta para traer el último comentario de la gestión[cite: 2]
        $subqueryComentarios = DB::table('historial_gestiones as h1')
            ->select('h1.ID_Cuenta', 'h1.comentarios as ultimo_comentario')
            ->whereRaw('h1.ID_Gestion = (SELECT MAX(h2.ID_Gestion) FROM historial_gestiones as h2 WHERE h2.ID_Cuenta = h1.ID_Cuenta)');

        // Cruzamos toda la información necesaria (vista global para administrador)[cite: 2]
        $query = DB::table('promesas_pago')
            ->join('cuentas_deuda', 'promesas_pago.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoin('usuarios', 'cuentas_deuda.ID_Usuario_Asignado', '=', 'usuarios.ID_Usuario')
            ->leftJoin('acuerdos_quita', 'promesas_pago.ID_Quita', '=', 'acuerdos_quita.ID_Quita')
            ->leftJoin('catalogo_buckets', 'cuentas_deuda.ID_Bucket', '=', 'catalogo_buckets.ID_Bucket') 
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
                'promesas_pago.Cumplida',
                'cuentas_deuda.ID_Estatus',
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
                'acuerdos_quita.Archivo_Carta_Convenio as documento',
                'quitas_resumen.porcentaje_maximo',
                'quitas_resumen.porcentaje_minimo',
                'quitas_resumen.pago_minimo',
                'quitas_resumen.pago_maximo',
                'comentarios_historial.ultimo_comentario',
                'catalogo_buckets.Nombre_Bucket'
            );

        // --- FILTROS ---[cite: 2]
        if ($request->filled('estatus_promesa') && $request->estatus_promesa !== 'Todos') {
            if ($request->estatus_promesa == 'Cumplida') {
                $query->where('cuentas_deuda.ID_Estatus', 18); // 18 = Pagada[cite: 2]
            } elseif ($request->estatus_promesa == 'Rota') {
                $query->where('cuentas_deuda.ID_Estatus', 8); // 8 = Promesa Rota[cite: 1, 2]
            } elseif ($request->estatus_promesa == 'Pendiente') {
                $query->whereNotIn('cuentas_deuda.ID_Estatus', [8, 18]); // Excluimos Rota y Pagada[cite: 1, 2]
            }
        } else {
            if (!$request->filled('estatus_promesa')) {
                $query->whereNotIn('cuentas_deuda.ID_Estatus', [8, 18]);
            }
        }

        if ($request->filled('deudor')) {
            $query->where('deudores.Nombre_completo', 'like', '%' . $request->deudor . '%');
        }

        if ($request->filled('fecha_promesa')) {
            $query->whereDate('promesas_pago.Fecha_Limite', $request->fecha_promesa);
        }

        // Paginamos[cite: 2]
        $promesas = $query->orderBy('promesas_pago.Fecha_Limite', 'asc')->paginate(15);

        // --- ADECUACIONES Y CORRECCIONES ---[cite: 2]
        $promesas->getCollection()->transform(function ($promesa) {
            $deuda = (float) $promesa->deuda_total;
            $pago_acordado = (float) $promesa->Monto_Acordado;
            
            if ($deuda > 0 && $pago_acordado >= 0 && $deuda >= $pago_acordado) {
                $promesa->monto_ahorrado = $deuda - $pago_acordado;
                $promesa->porcentaje_descuento = round(($promesa->monto_ahorrado / $deuda) * 100, 2);
            } else {
                $promesa->monto_ahorrado = 0;
                $promesa->porcentaje_descuento = 0;
            }

            if ($promesa->ID_Estatus == 18 || $promesa->Cumplida == 1) {
                $promesa->Estatus_Promesa = 'Cumplida';
            } elseif ($promesa->ID_Estatus == 8) {
                $promesa->Estatus_Promesa = 'Rota';
            } else {
                $promesa->Estatus_Promesa = 'Pendiente';
            }

            if (!empty($promesa->documento)) {
                $promesa->s3_url = asset('storage/' . $promesa->documento);
            } else {
                $promesa->s3_url = null;
            }

            return $promesa;
        });

        $filtros = $request->all();

        return view('admin.promesas', compact('promesas', 'filtros'));
    }

    public function marcarPagada(Request $request, $idCuenta)
    {
        try {
            DB::beginTransaction();

            $cuenta = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            $estatusInicial = $cuenta ? $cuenta->ID_Estatus : null;
            
            // Validamos que se reciba el comentario del modal.
            $comentario = $request->input('comentario');
            $comentarioFinal = $comentario ? "Liquidación (Admin): " . $comentario : 'El cliente cumplió con la promesa de pago. Cuenta liquidada (Registrado por Admin).';

            // 1. Actualizar cuenta a Pagada (ID 18) y dejar saldos en 0[cite: 2]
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
                
            // Actualizar la promesa a cumplida en lugar de borrarla para tener registro histórico[cite: 2]
            DB::table('promesas_pago')->where('ID_Cuenta', $idCuenta)->update(['Cumplida' => 1]);

            // 2. Registrar en historial de gestiones[cite: 2]
            DB::table('historial_gestiones')->insert([
                'ID_Cuenta' => $idCuenta,
                'ID_Usuario' => Auth::id(),
                'Fecha_Hora' => now(),
                'Tipo_Contacto' => 'Liquidación',
                'comentarios' => $comentarioFinal, // Insertamos el comentario del modal
                'id_estatus_inicial' => $estatusInicial,
                'id_estatus_final' => 18,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return redirect()->route('admin.promesas')->with('success', '¡El pago se ha registrado correctamente! La cuenta ha sido liquidada.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.promesas')->with('error', 'Ocurrió un error al procesar el pago: ' . $e->getMessage());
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

            // Validamos que se reciba el comentario del modal.
            $comentario = $request->input('comentario');
            $comentarioFinal = $comentario ? "Incumplimiento (Admin): " . $comentario : 'El cliente no cumplió con el acuerdo en la fecha establecida. Se marca como Promesa Rota (Gestión Admin).';

            // 1. Actualizar estatus a Promesa Rota[cite: 2]
            DB::table('cuentas_deuda')
                ->where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Estatus' => $estatusRota->ID_Estatus,
                    'Estatus_Descripcion' => 'Promesa Rota',
                    'updated_at' => now()
                ]);

            // 3. Registrar en historial[cite: 2]
            DB::table('historial_gestiones')->insert([
                'ID_Cuenta' => $idCuenta,
                'ID_Usuario' => Auth::id(),
                'Fecha_Hora' => now(),
                'Tipo_Contacto' => 'Gestión General',
                'comentarios' => $comentarioFinal, // Insertamos el comentario del modal
                'id_estatus_inicial' => $estatusInicial,
                'id_estatus_final' => $estatusRota->ID_Estatus,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return redirect()->route('admin.promesas')->with('error', 'La promesa se ha marcado como incumplida. El estatus de la cuenta cambió a "Promesa Rota".');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.promesas')->with('error', 'Ocurrió un error al procesar el incumplimiento: ' . $e->getMessage());
        }
    }
}