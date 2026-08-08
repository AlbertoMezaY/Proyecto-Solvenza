<?php

namespace App\Http\Controllers\Abogado;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Deudor;

class DeudorController extends Controller
{
    public function index(Request $request)
    {
        $abogadoId = Auth::id();

        // Obtenemos los gestores (Rol 3)
        $gestores = DB::table('usuarios')->where('ID_Rol', 3)->get();

        // Catálogo de estatus general
        $catalogoEstatus = DB::table('catalogo_estatus')->get();

        // Catálogo filtrado para el modal
        $catalogoEstatusModal = DB::table('catalogo_estatus')
            ->whereNotIn('Nombre_Estatus', [
                'Carta Entregada',
                'No Localizado', 
                'En Proceso Judicial'
            ])
            ->get();

        // Bancos para el filtro
        $bancos = DB::table('cuentas_deuda')
            ->where('ID_Usuario_Asignado', $abogadoId)
            ->whereNotNull('Banco_Origen')
            ->distinct()
            ->pluck('Banco_Origen');

        // Subconsulta: Quitas modificada para traer los porcentajes
        $subqueryQuitas = DB::table('acuerdos_quita')
            ->select(
                'ID_Cuenta',
                DB::raw('MAX(Monto_Descuento) as quita_maxima'),
                DB::raw('MIN(Monto_Descuento) as quita_minima'),
                DB::raw('MIN(Porcentaje) as porcentaje_minimo'), // Corresponde al monto mayor a pagar
                DB::raw('MAX(Porcentaje) as porcentaje_maximo')  // Corresponde al monto menor a pagar
            )
            ->groupBy('ID_Cuenta');

        // Subconsulta: Documento guardado en Acuerdos Quita
        $subqueryDoc = DB::table('acuerdos_quita')
            ->select('ID_Cuenta', DB::raw('MAX(Monto_Descuento) as quita_seleccionada'), DB::raw('MAX(Archivo_Carta_Convenio) as Archivo_Carta_Convenio'))
            ->whereNotNull('Archivo_Carta_Convenio')
            ->where('Archivo_Carta_Convenio', '!=', '')
            ->groupBy('ID_Cuenta');

        // Subconsulta: Contador de Intentos
        $idsContador = DB::table('catalogo_estatus')
            ->whereIn('Nombre_Estatus', [
                'No Contesta / Buzón',
                'Cuelga la Llamada',
                'Recado con Tercero',
                'Contacto Establecido'
            ])
            ->pluck('ID_Estatus')
            ->toArray();

        $subqueryIntentos = DB::table('historial_gestiones')
            ->select('ID_Cuenta', DB::raw('COUNT(*) as total_intentos'))
            ->whereIn('id_estatus_final', $idsContador)
            ->groupBy('ID_Cuenta');

        // Subconsulta para traer los datos de la Promesa de Pago
        $subqueryPromesas = DB::table('promesas_pago')
            ->select('ID_Cuenta', DB::raw('MAX(Monto_Acordado) as promesa_monto'), DB::raw('MAX(Fecha_Limite) as promesa_fecha'))
            ->groupBy('ID_Cuenta');

        // Subconsulta para traer el último comentario registrado
        $subqueryComentarios = DB::table('historial_gestiones as h1')
            ->select('h1.ID_Cuenta', 'h1.comentarios as ultimo_comentario')
            ->whereRaw('h1.ID_Gestion = (SELECT MAX(h2.ID_Gestion) FROM historial_gestiones as h2 WHERE h2.ID_Cuenta = h1.ID_Cuenta)');

        // Iniciamos la consulta base con el Join de catalogo_buckets
        $query = DB::table('deudores')
            ->join('cuentas_deuda', 'deudores.ID_Deudor', '=', 'cuentas_deuda.ID_Deudor')
            ->leftJoin('catalogo_buckets', 'cuentas_deuda.ID_Bucket', '=', 'catalogo_buckets.ID_Bucket') // Nuevo Join
            ->leftJoin('direcciones', 'deudores.ID_Deudor', '=', 'direcciones.ID_Deudor')
            ->leftJoinSub($subqueryQuitas, 'quitas', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'quitas.ID_Cuenta');
            })
            ->leftJoinSub($subqueryDoc, 'docs', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'docs.ID_Cuenta');
            })
            ->leftJoinSub($subqueryIntentos, 'intentos', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'intentos.ID_Cuenta');
            })
            ->leftJoinSub($subqueryPromesas, 'promesas', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'promesas.ID_Cuenta');
            })
            ->leftJoinSub($subqueryComentarios, 'comentarios_historial', function ($join) {
                $join->on('cuentas_deuda.ID_Cuenta', '=', 'comentarios_historial.ID_Cuenta');
            })
            ->where(function ($q) use ($abogadoId) {
                $q->where('cuentas_deuda.ID_Usuario_Asignado', $abogadoId)
                  ->orWhereExists(function ($sub) use ($abogadoId) {
                      $sub->select(DB::raw(1))
                          ->from('historial_gestiones')
                          ->whereColumn('historial_gestiones.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
                          ->where('historial_gestiones.ID_Usuario', $abogadoId);
                  });
            })
            ->select(
                'deudores.ID_Deudor', 
                'cuentas_deuda.ID_Cuenta',
                'cuentas_deuda.ID_Usuario_Asignado',
                'deudores.Nombre_Completo as nombre_completo',
                'deudores.RFC_CURP',
                'deudores.Telefono_Principal',
                'deudores.Correo',
                'direcciones.Calle_Numero',
                'direcciones.Colonia',
                'direcciones.CP', 
                'cuentas_deuda.Monto_Original', 
                'cuentas_deuda.Saldo_Actual', 
                DB::raw('(cuentas_deuda.Saldo_Actual + IFNULL(cuentas_deuda.Intereses_Simples, 0) + IFNULL(cuentas_deuda.Intereses_Moratorios, 0)) as deuda_total'),
                'catalogo_buckets.Nombre_Bucket', // Nuevo campo
                'quitas.quita_maxima',
                'quitas.quita_minima',
                'quitas.porcentaje_minimo',       // Nuevo campo
                'quitas.porcentaje_maximo',       // Nuevo campo
                'docs.quita_seleccionada',
                'docs.Archivo_Carta_Convenio',
                'cuentas_deuda.Saldo_Vencido',
                'cuentas_deuda.Intereses_Simples',
                'cuentas_deuda.Intereses_Moratorios',
                'cuentas_deuda.Dias_Mora',
                'cuentas_deuda.Numero_Tarjeta',
                'cuentas_deuda.Tipo_Tarjeta',
                'cuentas_deuda.Banco_Origen as banco',
                'cuentas_deuda.Estatus_Descripcion as estado',
                'cuentas_deuda.ID_Estatus',
                'intentos.total_intentos',
                'promesas.promesa_monto',
                'promesas.promesa_fecha',
                'comentarios_historial.ultimo_comentario'
            );

        // --- LÓGICA DE FILTROS ---
        if ($request->filled('buscar_cuenta')) {
            $query->where('cuentas_deuda.ID_Cuenta', $request->buscar_cuenta);
        }

        $estadosBloqueados = ['Promesa de Pago', 'Revisión Legal', 'En Ruta', 'Cuenta Incobrable', 'Cuenta Pagada', 'Teléfonos Inválidos', 'Negativa de Pago', 'Convenio en Marcha'];

        if ($request->filled('estatus') && $request->estatus !== 'Todos') {
            $query->where('cuentas_deuda.ID_Estatus', $request->estatus);
        } else {
            $idsBloqueados = DB::table('catalogo_estatus')
                ->whereIn('Nombre_Estatus', $estadosBloqueados)
                ->pluck('ID_Estatus')
                ->toArray();

            $triggerIdRuta = session('trigger_en_ruta');
            $triggerIdRev = session('trigger_revision_legal');

            $query->where(function($q) use ($idsBloqueados, $triggerIdRuta, $triggerIdRev) {
                if (!empty($idsBloqueados)) {
                    $q->whereNotIn('cuentas_deuda.ID_Estatus', $idsBloqueados);
                }
                if ($triggerIdRuta) {
                    $q->orWhere('cuentas_deuda.ID_Cuenta', $triggerIdRuta);
                }
                if ($triggerIdRev) {
                    $q->orWhere('cuentas_deuda.ID_Cuenta', $triggerIdRev);
                }
            });
        }

        if ($request->filled('nombre')) {
            $query->where('deudores.Nombre_Completo', 'like', '%' . $request->nombre . '%');
        }
        if ($request->filled('banco') && $request->banco !== 'Todos') {
            $query->where('cuentas_deuda.Banco_Origen', $request->banco);
        }

        // --- ORDENAMIENTO ---
        if ($request->filled('ordenar')) {
            switch ($request->ordenar) {
                case 'monto_desc':
                    $query->orderByRaw('(cuentas_deuda.Saldo_Actual + IFNULL(cuentas_deuda.Intereses_Simples, 0) + IFNULL(cuentas_deuda.Intereses_Moratorios, 0)) DESC');
                    break;
                case 'monto_asc': 
                    $query->orderByRaw('(cuentas_deuda.Saldo_Actual + IFNULL(cuentas_deuda.Intereses_Simples, 0) + IFNULL(cuentas_deuda.Intereses_Moratorios, 0)) ASC');
                    break;
                case 'az':
                    $query->orderBy('deudores.Nombre_Completo', 'asc');
                    break;
                case 'za': 
                    $query->orderBy('deudores.Nombre_Completo', 'desc');
                    break;
                default:
                    $query->orderBy('deudores.Nombre_Completo', 'asc');
                    break;
            }
        } else {
            $query->orderBy('deudores.Nombre_Completo', 'asc');
        }

        $deudores = $query->get();

        // --- ANEXAR EL HISTORIAL COMPLETO DE GESTIONES PARA EL MODAL DE HISTÓRICO ---
        $cuentasIds = $deudores->pluck('ID_Cuenta')->toArray();
        if (!empty($cuentasIds)) {
            $historialCompleto = DB::table('historial_gestiones')
                ->leftJoin('catalogo_estatus', 'historial_gestiones.id_estatus_final', '=', 'catalogo_estatus.ID_Estatus')
                ->select(
                    'historial_gestiones.ID_Cuenta',
                    'historial_gestiones.Fecha_Hora',
                    'historial_gestiones.Tipo_Contacto',
                    'historial_gestiones.comentarios',
                    'catalogo_estatus.Nombre_Estatus'
                )
                ->whereIn('historial_gestiones.ID_Cuenta', $cuentasIds)
                ->orderBy('historial_gestiones.Fecha_Hora', 'desc')
                ->get()
                ->groupBy('ID_Cuenta');

            foreach ($deudores as $deudor) {
                $deudor->historial = isset($historialCompleto[$deudor->ID_Cuenta]) ? $historialCompleto[$deudor->ID_Cuenta] : [];
            }
        }

        return view('abogado.deudores', compact('deudores', 'catalogoEstatus', 'catalogoEstatusModal', 'bancos', 'gestores', 'estadosBloqueados'));
    }

    public function actualizarDatos(Request $request, $idCuenta)
    {
        // ... (Tu código actual para actualizar datos se mantiene igual)
        $request->validate([
            'nuevo_telefono' => 'nullable|string|max:50',
            'nuevo_correo' => 'nullable|email|max:255',
            'nueva_calle' => 'nullable|string|max:255',
            'nueva_colonia' => 'nullable|string|max:255',
            'nuevo_cp' => 'nullable|string|max:10',
        ]);

        try {
            DB::beginTransaction();

            $cuentaActual = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            if (!$cuentaActual) {
                throw new \Exception('La cuenta no existe.');
            }
            
            $idDeudor = $cuentaActual->ID_Deudor;

            $datosDeudorUpdate = [];
            if ($request->filled('nuevo_telefono')) $datosDeudorUpdate['Telefono_Principal'] = $request->nuevo_telefono;
            if ($request->filled('nuevo_correo')) $datosDeudorUpdate['Correo'] = $request->nuevo_correo;

            if (!empty($datosDeudorUpdate)) {
                DB::table('deudores')->where('ID_Deudor', $idDeudor)->update($datosDeudorUpdate);
            }

            $datosDireccionUpdate = [];
            if ($request->filled('nueva_calle')) $datosDireccionUpdate['Calle_Numero'] = $request->nueva_calle;
            if ($request->filled('nueva_colonia')) $datosDireccionUpdate['Colonia'] = $request->nueva_colonia;
            if ($request->filled('nuevo_cp')) $datosDireccionUpdate['CP'] = $request->nuevo_cp;

            if (!empty($datosDireccionUpdate)) {
                $existeDireccion = DB::table('direcciones')->where('ID_Deudor', $idDeudor)->exists();
                if ($existeDireccion) {
                    DB::table('direcciones')->where('ID_Deudor', $idDeudor)->update($datosDireccionUpdate);
                } else {
                    $datosDireccionUpdate['ID_Deudor'] = $idDeudor;
                    DB::table('direcciones')->insert($datosDireccionUpdate);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Los datos del cliente se actualizaron correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ocurrió un error al actualizar los datos: ' . $e->getMessage());
        }
    }

    public function actualizarEstatus(Request $request, $idCuenta)
    {
        // ... (Tu código actual para actualizar estatus se mantiene igual)
        $request->validate([
            'id_estatus' => 'required|integer',
            'comentarios' => 'required|string|max:1000',
            'id_gestor' => 'nullable|integer',
            'monto_acordado' => 'nullable|numeric|min:0',
            'fecha_limite_pago' => 'nullable|date',
            'despacho' => 'nullable|string|max:255',
            'monto_quita' => 'nullable|string', 
            'documento_quita' => 'nullable|file|mimes:pdf,doc,docx|max:5120'
        ]);

        $estatus = DB::table('catalogo_estatus')->where('ID_Estatus', $request->id_estatus)->first();

        if (!$estatus) {
            return redirect()->back()->with('error', 'El estatus seleccionado no es válido.');
        }

        try {
            DB::beginTransaction();

            $cuentaActual = DB::table('cuentas_deuda')->where('ID_Cuenta', $idCuenta)->first();
            
            $ultimoHistorial = DB::table('historial_gestiones')
                ->where('ID_Cuenta', $idCuenta)
                ->orderBy('ID_Gestion', 'desc')
                ->first();
            
            $estatusInicial = $ultimoHistorial ? $ultimoHistorial->id_estatus_final : ($cuentaActual ? $cuentaActual->ID_Estatus : null);
            
            $estatusInicialObj = DB::table('catalogo_estatus')->where('ID_Estatus', $estatusInicial)->first();
            
            $wasPromesaDePago = ($estatusInicialObj && $estatusInicialObj->Nombre_Estatus === 'Promesa de Pago');

            $etapaCatalogo = DB::table('catalogo_etapas')->where('ID_Etapa', $estatus->ID_Etapa)->first();
            $etapa = $etapaCatalogo ? $etapaCatalogo->Nombre_Etapa : 'Desconocida';

            $idUsuarioAsignado = $cuentaActual->ID_Usuario_Asignado; 
            $comentarioFinal = $request->comentarios;
            
            $idEstatusParaHistorial = $estatus->ID_Estatus;
            $idEstatusParaCuenta = $estatus->ID_Estatus;
            
            $isDerivacionRuta = in_array($estatus->Nombre_Estatus, ['Teléfonos Inválidos', 'Negativa de Pago', 'Promesa Rota']);
            $isEnRuta = ($estatus->Nombre_Estatus === 'En Ruta');
            $dispararEnRuta = false;

            $idQuitaAsignada = null;

            if ($request->hasFile('documento_quita')) {
                $path = $request->file('documento_quita')->store('documentos_quitas', 'public'); 

                if (is_numeric($request->monto_quita)) {
                    DB::table('acuerdos_quita')
                        ->where('ID_Cuenta', $idCuenta)
                        ->where('Monto_Descuento', $request->monto_quita)
                        ->update(['Archivo_Carta_Convenio' => $path]);
                    
                    $idQuitaAsignada = DB::table('acuerdos_quita')
                        ->where('ID_Cuenta', $idCuenta)
                        ->where('Monto_Descuento', $request->monto_quita)
                        ->value('ID_Quita');
                } else {
                    $primerAcuerdo = DB::table('acuerdos_quita')->where('ID_Cuenta', $idCuenta)->orderBy('Monto_Descuento', 'desc')->first();
                    if ($primerAcuerdo) {
                        DB::table('acuerdos_quita')
                            ->where('ID_Quita', $primerAcuerdo->ID_Quita)
                            ->update(['Archivo_Carta_Convenio' => $path]);
                        $idQuitaAsignada = $primerAcuerdo->ID_Quita;
                    } else {
                        $idQuitaAsignada = DB::table('acuerdos_quita')->insertGetId([
                            'ID_Cuenta' => $idCuenta,
                            'Monto_Descuento' => 0,
                            'Porcentaje' => 0, 
                            'Archivo_Carta_Convenio' => $path
                        ]);
                    }
                    $comentarioFinal = "[DOC ADJUNTO: " . strtoupper($request->monto_quita) . "] " . $comentarioFinal;
                }
            } elseif (is_numeric($request->monto_quita)) {
                $idQuitaAsignada = DB::table('acuerdos_quita')
                    ->where('ID_Cuenta', $idCuenta)
                    ->where('Monto_Descuento', $request->monto_quita)
                    ->value('ID_Quita');
            }
            
            if ($isEnRuta || $isDerivacionRuta) {
                if ($request->filled('id_gestor')) {
                    $idUsuarioAsignado = $request->id_gestor;

                    $rutaDiaria = DB::table('rutas_diarias')
                        ->where('ID_Usuario_Campo', $idUsuarioAsignado)
                        ->whereDate('Fecha_Asignacion', now()->toDateString())
                        ->first();

                    if ($rutaDiaria) {
                        $idRuta = $rutaDiaria->ID_Ruta;
                    } else {
                        $idEstatusRuta = $isDerivacionRuta ? 
                            DB::table('catalogo_estatus')->where('Nombre_Estatus', 'En Ruta')->value('ID_Estatus') : 
                            $estatus->ID_Estatus;

                        $idRuta = DB::table('rutas_diarias')->insertGetId([
                            'ID_Usuario_Campo'  => $idUsuarioAsignado,
                            'Fecha_Asignacion'  => now(),
                            'ID_Estatus'        => $idEstatusRuta
                        ]);
                    }

                    DB::table('detalle_rutas')->insert([
                        'ID_Ruta'           => $idRuta,
                        'ID_Cuenta'         => $idCuenta,
                        'ID_Usuario_Asigno' => Auth::id(), 
                        'Orden_Visita'      => $estatus->ID_Estatus,
                        'ID_Quita'          => $idQuitaAsignada,
                        'Comentarios'       => $request->comentarios,
                        'Estado_Visita'     => 'Pendiente'
                    ]);
                }

                if ($isDerivacionRuta) {
                    $dispararEnRuta = true; 
                    $estatusEnRuta = DB::table('catalogo_estatus')->where('Nombre_Estatus', 'En Ruta')->first();
                    if ($estatusEnRuta) {
                        $idEstatusParaCuenta = $estatusEnRuta->ID_Estatus;
                    }
                }
            }
            elseif (in_array($estatus->Nombre_Estatus, ['Revisión Legal', 'Cuenta Incobrable', 'Cuenta Pagada'])) {
                $idUsuarioAsignado = null; 
                if ($estatus->Nombre_Estatus === 'Revisión Legal' && $request->filled('despacho')) {
                    $comhomentarioFinal = "Despacho asignado: " . $request->despacho . " | " . $comentarioFinal;
                }
            }
            elseif ($estatus->Nombre_Estatus === 'Promesa de Pago') {
                if (!$wasPromesaDePago) {
                    if (!$request->filled('monto_acordado') || !$request->filled('fecha_limite_pago')) {
                        throw new \Exception("Para guardar una Promesa de Pago es obligatorio indicar el monto acordado y la fecha límite.");
                    }

                    DB::table('promesas_pago')->insert([
                        'ID_Cuenta'         => $idCuenta,
                        'ID_Quita'          => $idQuitaAsignada,
                        'Monto_Acordado'    => $request->monto_acordado,
                        'Fecha_Limite'      => $request->fecha_limite_pago,
                        'created_at'        => now(),
                        'updated_at'        => now()
                    ]);
                }
            }

            $nuevoEstatusDescripcion = $estatus->Nombre_Estatus;

            $estatusContador = [
                'No Contesta / Buzón',
                'Cuelga la Llamada',
                'Recado con Tercero',
                'Contacto Establecido'
            ];

            if (in_array($estatus->Nombre_Estatus, $estatusContador)) {
                $idsContador = DB::table('catalogo_estatus')
                    ->whereIn('Nombre_Estatus', $estatusContador)
                    ->pluck('ID_Estatus')
                    ->toArray();

                $conteoPrevio = DB::table('historial_gestiones')
                    ->where('ID_Cuenta', $idCuenta)
                    ->whereIn('id_estatus_final', $idsContador)
                    ->count();

                $intento = $conteoPrevio + 1;
                
                if ($intento >= 10) {
                    $dispararEnRuta = true;
                    $estatusEnRuta = DB::table('catalogo_estatus')->where('Nombre_Estatus', 'En Ruta')->first();
                    if ($estatusEnRuta) {
                        $idEstatusParaCuenta = $estatusEnRuta->ID_Estatus;
                        $nuevoEstatusDescripcion = 'En Ruta';
                    }
                } 
            }

            DB::table('cuentas_deuda')
                ->where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Estatus'          => $idEstatusParaCuenta,
                    'Estatus_Descripcion' => $nuevoEstatusDescripcion,
                    'ID_Usuario_Asignado' => $idUsuarioAsignado,
                    'updated_at'          => now()
                ]);

            DB::table('historial_gestiones')->insert([
                'ID_Cuenta'          => $idCuenta,
                'ID_Usuario'         => Auth::id(), 
                'Fecha_Hora'         => now(),
                'Tipo_Contacto'      => $etapa,     
                'comentarios'        => $comentarioFinal, 
                'created_at'         => now(),
                'updated_at'         => now(),
                'id_estatus_inicial' => $estatusInicial, 
                'id_estatus_final'   => $idEstatusParaHistorial,
            ]);

            DB::commit();

            if ($wasPromesaDePago) {
                return redirect('/abogado/cuentas')->with('success', 'Gestión procesada. Redirigido a Cuentas y Saldos.');
            }

            if ($dispararEnRuta) {
                return redirect()->route('abogado.deudores')
                    ->with('trigger_en_ruta', $idCuenta)
                    ->with('success', 'Gestión guardada. La cuenta ha sido derivada a En Ruta.');
            }

            if ($idUsuarioAsignado === null && !in_array($estatus->Nombre_Estatus, ['En Ruta', 'Teléfonos Inválidos', 'Negativa de Pago'])) {
                return redirect()->route('abogado.deudores')
                    ->with('success', 'Gestión guardada exitosamente. La cuenta ha sido derivada a ' . $estatus->Nombre_Estatus . '.');
            }

            return redirect()->back()->with('success', 'Estatus y gestión guardados correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ocurrió un error al guardar la gestión: ' . $e->getMessage());
        }
    }
}