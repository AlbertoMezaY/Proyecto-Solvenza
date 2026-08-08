<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Deudor;

class RutaController extends Controller
{
    public function index(Request $request)
    {
        $gestores = DB::table('usuarios')->where('ID_Rol', 3)->get();
        $catalogoEstatusRutas = DB::table('catalogo_estatus')->whereIn('ID_Etapa', [2, 3])->get();

        $subqueryEvidencias = DB::table('evidencias_visita')
            ->select('ID_Visita', DB::raw('GROUP_CONCAT(CONCAT(Tipo_Evidencia, "|||", URL_Foto) SEPARATOR "@@@") as fotos'))
            ->groupBy('ID_Visita');

        $subqueryUltimaVisita = DB::table('visitas_campo')
            ->join('detalle_rutas', 'visitas_campo.ID_Detalle', '=', 'detalle_rutas.ID_Detalle')
            ->leftJoinSub($subqueryEvidencias, 'evidencias', function($join) {
                $join->on('visitas_campo.ID_Visita', '=', 'evidencias.ID_Visita');
            })
            ->select(
                'detalle_rutas.ID_Cuenta',
                'visitas_campo.Observaciones as visita_observaciones',
                'visitas_campo.URL_Firma_Digital as visita_firma',
                'visitas_campo.created_at as visita_fecha',
                'evidencias.fotos as visita_fotos'
            )
            ->whereIn('visitas_campo.ID_Visita', function($query) {
                $query->select(DB::raw('MAX(vc.ID_Visita)'))
                      ->from('visitas_campo as vc')
                      ->join('detalle_rutas as dr', 'vc.ID_Detalle', '=', 'dr.ID_Detalle')
                      ->groupBy('dr.ID_Cuenta');
            });

        $subqueryVisitas = DB::table('detalle_rutas')
            ->select('ID_Cuenta', DB::raw('COUNT(*) as total_visitas'))
            ->groupBy('ID_Cuenta');

        $subqueryDetalle = DB::table('detalle_rutas')
            ->join('rutas_diarias', 'detalle_rutas.ID_Ruta', '=', 'rutas_diarias.ID_Ruta')
            ->leftJoin('acuerdos_quita', 'detalle_rutas.ID_Quita', '=', 'acuerdos_quita.ID_Quita')
            ->leftJoin('usuarios', 'rutas_diarias.ID_Usuario_Campo', '=', 'usuarios.ID_Usuario')
            ->select(
                'detalle_rutas.ID_Cuenta',
                'detalle_rutas.ID_Usuario_Asigno',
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

        // MODIFICACIÓN AQUÍ: Se agregaron los porcentajes a la subconsulta
        $subqueryQuitas = DB::table('acuerdos_quita')
            ->select(
                'ID_Cuenta',
                DB::raw('MAX(Monto_Descuento) as quita_maxima'),
                DB::raw('MIN(Monto_Descuento) as quita_minima'),
                DB::raw('MAX(Porcentaje) as porcentaje_maximo'),
                DB::raw('MIN(Porcentaje) as porcentaje_minimo')
            )
            ->groupBy('ID_Cuenta');

        // Consulta Global sin restricción de Asignador
        $query = Deudor::join('cuentas_deuda', 'deudores.ID_Deudor', '=', 'cuentas_deuda.ID_Deudor')
            ->join('catalogo_estatus', 'cuentas_deuda.ID_Estatus', '=', 'catalogo_estatus.ID_Estatus')
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoin('catalogo_buckets', 'cuentas_deuda.ID_Bucket', '=', 'catalogo_buckets.ID_Bucket') // MODIFICACIÓN AQUÍ: Join de buckets
            ->leftJoinSub($subqueryDetalle, 'ruta_info', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'ruta_info.ID_Cuenta');
            })
            ->leftJoinSub($subqueryUltimaVisita, 'ultima_visita', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'ultima_visita.ID_Cuenta');
            })
            ->leftJoinSub($subqueryQuitas, 'quitas_resumen', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas_resumen.ID_Cuenta');
            })
            ->leftJoinSub($subqueryVisitas, 'visitas_conteo', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'visitas_conteo.ID_Cuenta');
            })
            ->whereIn('catalogo_estatus.ID_Etapa', [2, 3]) 
            ->select(
                'cuentas_deuda.ID_Cuenta',
                'deudores.Nombre_completo as nombre_completo',
                'deudores.RFC_CURP',
                'deudores.Telefono_Principal',
                'deudores.Correo',
                'direcciones.Calle_Numero',
                'direcciones.Colonia',
                'direcciones.CP',
                'catalogo_buckets.Nombre_Bucket', // MODIFICACIÓN AQUÍ: Se trae el Bucket
                'cuentas_deuda.Banco_Origen as banco',
                'cuentas_deuda.Dias_Mora',
                'cuentas_deuda.Numero_Tarjeta',
                'cuentas_deuda.Tipo_Tarjeta',
                DB::raw('(cuentas_deuda.Saldo_Actual + IFNULL(cuentas_deuda.Intereses_Simples, 0) + IFNULL(cuentas_deuda.Intereses_Moratorios, 0)) as deuda_total'),
                'catalogo_estatus.Nombre_Estatus as estado',
                'quitas_resumen.quita_maxima',
                'quitas_resumen.quita_minima',
                'quitas_resumen.porcentaje_maximo', // MODIFICACIÓN AQUÍ: Se traen los porcentajes
                'quitas_resumen.porcentaje_minimo', // MODIFICACIÓN AQUÍ: Se traen los porcentajes
                'ruta_info.gestor_campo',
                'ruta_info.ruta_comentarios',
                'ruta_info.quita_monto',
                'ruta_info.ruta_documento',
                'ultima_visita.visita_observaciones', 
                'ultima_visita.visita_firma',
                'ultima_visita.visita_fotos',
                'ultima_visita.visita_fecha',
                'visitas_conteo.total_visitas as contador_visitas'
            );

        if ($request->filled('nombre')) {
            $query->where('deudores.Nombre_completo', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('estatus') && $request->estatus !== 'Todos') {
            $query->where('cuentas_deuda.ID_Estatus', $request->estatus);
        }

        $rutas = $query->get();

        return view('admin.rutas', compact('rutas', 'catalogoEstatusRutas', 'gestores'));
    }

    public function reasignar(Request $request, $idCuenta)
    {
        $request->validate([
            'id_gestor' => 'required|integer',
            'fecha_asignacion' => 'required|date',
            'documento_ruta' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'monto_quita' => 'nullable|string',
            'monto_manual' => 'nullable|numeric|min:0',
            'comentarios' => 'nullable|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $cuentaActual = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            $estatusInicial = $cuentaActual->ID_Estatus;

            $idQuitaAsignada = null;
            if ($request->hasFile('documento_ruta')) {
                $path = $request->file('documento_ruta')->store('documentos_quitas', 'public');
                $primerAcuerdo = DB::table('acuerdos_quita')->where('ID_Cuenta', $idCuenta)->orderBy('Monto_Descuento', 'desc')->first();
                
                if ($primerAcuerdo) {
                    DB::table('acuerdos_quita')->where('ID_Quita', $primerAcuerdo->ID_Quita)->update(['Archivo_Carta_Convenio' => $path]);
                    $idQuitaAsignada = $primerAcuerdo->ID_Quita;
                } else {
                    $idQuitaAsignada = DB::table('acuerdos_quita')->insertGetId([
                        'ID_Cuenta' => $idCuenta,
                        'Monto_Descuento' => 0,
                        'Archivo_Carta_Convenio' => $path
                    ]);
                }
            }

            $idEstatusEnRuta = 10; 

            $rutaDiaria = DB::table('rutas_diarias')
                ->where('ID_Usuario_Campo', $request->id_gestor)
                ->whereDate('Fecha_Asignacion', $request->fecha_asignacion)
                ->first();

            if ($rutaDiaria) {
                $idRuta = $rutaDiaria->ID_Ruta;
            } else {
                $idRuta = DB::table('rutas_diarias')->insertGetId([
                    'ID_Usuario_Campo'  => $request->id_gestor,
                    'Fecha_Asignacion'  => $request->fecha_asignacion,
                    'ID_Estatus'        => $idEstatusEnRuta
                ]);
            }

            if ($request->filled('monto_manual')) {
                $nuevoAcuerdo = DB::table('acuerdos_quita')->insertGetId([
                    'ID_Cuenta' => $idCuenta,
                    'Monto_Descuento' => $request->monto_manual,
                    'Archivo_Carta_Convenio' => $request->hasFile('documento_ruta') ? $path : null
                ]);
                $idQuitaAsignada = $nuevoAcuerdo;
            } elseif ($request->filled('monto_quita') && $request->monto_quita !== 'manual') {
                $idQuitaAsignada = DB::table('acuerdos_quita')
                    ->where('ID_Cuenta', $idCuenta)
                    ->where('Monto_Descuento', $request->monto_quita)
                    ->value('ID_Quita');
            }

            $comentarioReasignacion = 'Reasignado por Admin. Programado para: ' . date('d/m/Y', strtotime($request->fecha_asignacion));
            if ($request->filled('comentarios')) {
                $comentarioReasignacion .= '. Notas: ' . $request->comentarios;
            }

            DB::table('detalle_rutas')->insert([
                'ID_Ruta'           => $idRuta,
                'ID_Cuenta'         => $idCuenta,
                'ID_Usuario_Asigno' => Auth::id(),
                'Orden_Visita'      => $idEstatusEnRuta,
                'ID_Quita'          => $idQuitaAsignada, 
                'Comentarios'       => $comentarioReasignacion
            ]);

            DB::table('cuentas_deuda')
                ->where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Estatus'          => $idEstatusEnRuta,
                    'Estatus_Descripcion' => 'En Ruta',
                    'ID_Usuario_Asignado' => $request->id_gestor,
                    'updated_at'          => now()
                ]);

            DB::table('historial_gestiones')->insert([
                'ID_Cuenta'          => $idCuenta,
                'ID_Usuario'         => Auth::id(), 
                'Fecha_Hora'         => now(),
                'Tipo_Contacto'      => 'Domiciliaria',     
                'comentarios'        => 'Cuenta reasignada a nueva ruta de campo para la fecha: ' . date('d/m/Y', strtotime($request->fecha_asignacion)), 
                'created_at'         => now(),
                'updated_at'         => now(),
                'id_estatus_inicial' => $estatusInicial, 
                'id_estatus_final'   => $idEstatusEnRuta,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'La cuenta ha sido reasignada a ruta exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al reasignar la ruta: ' . $e->getMessage());
        }
    }

    public function asignarLegal(Request $request, $idCuenta)
    {
        $request->validate([
            'despacho' => 'required|string|max:255',
            'comentarios' => 'required|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $cuentaActual = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            $estatusInicial = $cuentaActual->ID_Estatus;
            
            $idEstatusLegal = 15; 

            DB::table('cuentas_deuda')
                ->where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Estatus'          => $idEstatusLegal,
                    'Estatus_Descripcion' => 'Revisión Legal',
                    'ID_Usuario_Asignado' => null, 
                    'updated_at'          => now()
                ]);

            $comentarioFinal = "Despacho asignado: " . $request->despacho . " | Notas Adicionales: " . $request->comentarios;

            DB::table('historial_gestiones')->insert([
                'ID_Cuenta'          => $idCuenta,
                'ID_Usuario'         => Auth::id(), 
                'Fecha_Hora'         => now(),
                'Tipo_Contacto'      => 'Judicial',     
                'comentarios'        => $comentarioFinal, 
                'created_at'         => now(),
                'updated_at'         => now(),
                'id_estatus_inicial' => $estatusInicial, 
                'id_estatus_final'   => $idEstatusLegal,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'La cuenta ha sido derivada a Revisión Legal exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al procesar la asignación a legal: ' . $e->getMessage());
        }
    }
}