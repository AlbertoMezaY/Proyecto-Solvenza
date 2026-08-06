<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;
use App\Models\CuentaDeuda; 

class DelegacionController extends Controller
{
    public function index(Request $request)
    {
        // 1. Traemos a los Abogados
        $abogados = Usuario::where('ID_Rol', 2)->where('Activo', 1)->get();

        // 2. Traemos los bancos únicos
        $bancos = CuentaDeuda::select('Banco_Origen')
                             ->whereNotNull('Banco_Origen')
                             ->where('Banco_Origen', '!=', '')
                             ->distinct()
                             ->pluck('Banco_Origen');

        // 3. Consulta Base: SOLO cuentas SIN abogado asignado
        // Se actualizaron las subconsultas para evitar duplicidad y extraer los montos de quita reales
        $query = CuentaDeuda::select(
                'cuentas_deuda.*', 
                'deudores.Nombre_Completo',
                // Sumamos los campos para obtener la Deuda Total real
                DB::raw('(COALESCE(cuentas_deuda.Monto_Original, 0) + COALESCE(cuentas_deuda.Intereses_Simples, 0) + COALESCE(cuentas_deuda.Intereses_Moratorios, 0)) as Deuda_Total_Calculada')
            )
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            // Obtenemos el monto mínimo y máximo a cobrar desde la tabla acuerdos_quita usando subconsultas
            ->addSelect([
                'Monto_Minimo_Cobrar' => DB::table('acuerdos_quita')
                    ->select(DB::raw('MIN(Monto_Descuento)'))
                    ->whereColumn('acuerdos_quita.ID_Cuenta', 'cuentas_deuda.ID_Cuenta'),
                    
                'Monto_Maximo_Cobrar' => DB::table('acuerdos_quita')
                    ->select(DB::raw('MAX(Monto_Descuento)'))
                    ->whereColumn('acuerdos_quita.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
            ])
            ->whereNull('cuentas_deuda.ID_Usuario_Asignado');

        // 4. Aplicamos el Filtro de Banco (Unico filtro disponible)
        $bancoActual = $request->banco ?? 'Todos';
        if ($bancoActual != 'Todos') {
            $query->where('cuentas_deuda.Banco_Origen', $bancoActual);
        }

        // 5. Aplicamos el Filtro de Ordenamiento
        $ordenActual = $request->ordenar_por ?? '';
        switch ($ordenActual) {
            case 'az':
                $query->orderBy('deudores.Nombre_Completo', 'asc');
                break;
            case 'za':
                $query->orderBy('deudores.Nombre_Completo', 'desc');
                break;
            case 'mayor_menor':
                $query->orderBy('cuentas_deuda.Saldo_Actual', 'desc');
                break;
            case 'menor_mayor':
                $query->orderBy('cuentas_deuda.Saldo_Actual', 'asc');
                break;
            default:
                $query->orderBy('cuentas_deuda.ID_Cuenta', 'asc');
                break;
        }

        // 6. Obtenemos los resultados paginados
        $cuentas = $query->paginate(50)->appends($request->all());

        // 7. Enviamos los filtros a la vista
        $filtros = [
            'banco' => $bancoActual,
            'ordenar_por' => $ordenActual
        ];

        // 8. Retornamos la vista correcta
        return view('admin.delegacion_cartera', compact('abogados', 'cuentas', 'filtros', 'bancos'));
    }

    public function asignarMasivo(Request $request)
    {
        $request->validate([
            'cuentas' => 'required|array',
            'abogado_id' => 'required|exists:usuarios,ID_Usuario'
        ]);

        $idEstatusAsignado = 1; // Este es el estatus que estás asignando por defecto

        // A. Buscamos la "Etapa" en el catalogo_estatus dependiendo del estatus asignado
        $etapaContacto = DB::table('catalogo_estatus')
            ->join('catalogo_etapas', 'catalogo_estatus.ID_Etapa', '=', 'catalogo_etapas.ID_Etapa')
            ->where('catalogo_estatus.ID_Estatus', $idEstatusAsignado)
            ->value('catalogo_etapas.Nombre_Etapa');

        // Si por alguna razón no encuentra la etapa, le ponemos un fallback para evitar errores
        $tipoContactoFinal = $etapaContacto ? $etapaContacto : 'Call Center';

        // 1. Actualizamos la tabla de cuentas
        CuentaDeuda::whereIn('ID_Cuenta', $request->cuentas)
            ->update([
                'ID_Usuario_Asignado' => $request->abogado_id,
                'ID_Estatus'          => $idEstatusAsignado,
                'Estatus_Descripcion' => 'Sin Gestionar'
            ]);

        // 2. Preparamos los datos para el historial de gestiones
        $historialData = [];
        foreach ($request->cuentas as $idCuenta) {
            $historialData[] = [
                'ID_Cuenta'          => $idCuenta,
                'ID_Usuario'         => $request->abogado_id,   
                'ID_Estatus_Inicial' => $idEstatusAsignado,
                'ID_Estatus_Final'   => $idEstatusAsignado,
                'Tipo_Contacto'      => $tipoContactoFinal, // <-- AQUÍ INSERTAMOS LA ETAPA OBTENIDA DE LA BASE DE DATOS
                'Comentarios'        => 'Asignado a un abogado de manera manual',
                'created_at'         => now(),
                'updated_at'         => now(),
            ];
        }

        // 3. Insertamos todos los registros de una vez en historial_gestiones
        DB::table('historial_gestiones')->insert($historialData);

        return redirect()->back()->with('success', 'Carteras asignadas correctamente y registradas en el historial.');
    }

    // NUEVA FUNCIÓN PARA ASIGNACIÓN ALEATORIA / EQUITATIVA
    public function asignarAleatorio(Request $request)
    {
        $request->validate([
            'cuentas' => 'required|array'
        ]);

        // 1. Obtenemos a todos los abogados activos (Rol = 2)
        $abogados = Usuario::where('ID_Rol', 2)->where('Activo', 1)->get();

        if ($abogados->isEmpty()) {
            return redirect()->back()->withErrors('No hay abogados disponibles en el sistema para asignar las cuentas.');
        }

        $idEstatusAsignado = 1;

        $etapaContacto = DB::table('catalogo_estatus')
            ->join('catalogo_etapas', 'catalogo_estatus.ID_Etapa', '=', 'catalogo_etapas.ID_Etapa')
            ->where('catalogo_estatus.ID_Estatus', $idEstatusAsignado)
            ->value('catalogo_etapas.Nombre_Etapa');

        $tipoContactoFinal = $etapaContacto ? $etapaContacto : 'Call Center';

        $historialData = [];
        $totalAbogados = $abogados->count();
        $index = 0;

        foreach ($request->cuentas as $idCuenta) {
            // Repartición equitativa (1 al primero, 1 al segundo, etc.)
            $abogado = $abogados[$index % $totalAbogados];

            // 1. Actualizamos la cuenta con el abogado seleccionado de forma equitativa
            CuentaDeuda::where('ID_Cuenta', $idCuenta)
                ->update([
                    'ID_Usuario_Asignado' => $abogado->ID_Usuario,
                    'ID_Estatus'          => $idEstatusAsignado,
                    'Estatus_Descripcion' => 'Sin Gestionar'
                ]);

            // 2. Preparamos el registro para el historial
            $historialData[] = [
                'ID_Cuenta'          => $idCuenta,
                'ID_Usuario'         => $abogado->ID_Usuario,   
                'ID_Estatus_Inicial' => $idEstatusAsignado,
                'ID_Estatus_Final'   => $idEstatusAsignado,
                'Tipo_Contacto'      => $tipoContactoFinal,
                'Comentarios'        => 'Asignado a un abogado de manera aleatoria',
                'created_at'         => now(),
                'updated_at'         => now(),
            ];

            $index++;
        }

        // 3. Insertamos el historial en bloque
        DB::table('historial_gestiones')->insert($historialData);

        return redirect()->back()->with('success', "Se han asignado las carteras de manera aleatoria a $totalAbogados abogados.");
    }
}