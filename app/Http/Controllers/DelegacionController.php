<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\CuentaDeuda; 

class DelegacionController extends Controller
{
    public function index(Request $request)
    {
        // 1. Traemos a los Abogados
        $abogados = Usuario::where('ID_Rol', 2)->where('Activo', 1)->get();

        // 2. Preparamos la consulta base
        $query = CuentaDeuda::select('cuentas_deuda.*', 'deudores.Nombre_Completo', 'abogados.Nombre as Nombre_Abogado')
            ->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->leftJoin('usuarios as abogados', 'cuentas_deuda.ID_Usuario_Asignado', '=', 'abogados.ID_Usuario');

        // 3. Aplicamos el Filtro de Banco
        if ($request->filled('banco') && $request->banco != 'Todos') {
            $query->where('cuentas_deuda.Banco_Origen', $request->banco);
        }

        // 4. Aplicamos el Filtro de Estado de Asignación
        if ($request->filled('estado')) {
            if ($request->estado == 'Asignado') {
                $query->whereNotNull('cuentas_deuda.ID_Usuario_Asignado');
            } elseif ($request->estado == 'Sin Asignar') {
                $query->whereNull('cuentas_deuda.ID_Usuario_Asignado');
            }
        } else {
            // Comportamiento por defecto
            $query->whereNull('cuentas_deuda.ID_Usuario_Asignado');
        }

        // 5. Ordenamiento Alfabético Independiente
        if ($request->filled('orden_nombre')) {
            if ($request->orden_nombre == 'az') {
                $query->orderBy('deudores.Nombre_Completo', 'asc');
            } elseif ($request->orden_nombre == 'za') {
                $query->orderBy('deudores.Nombre_Completo', 'desc');
            }
        }

        // 6. Ordenamiento por Monto Independiente
        if ($request->filled('orden_monto')) {
            if ($request->orden_monto == 'menor_mayor') {
                $query->orderBy('cuentas_deuda.Saldo_Actual', 'asc');
            } elseif ($request->orden_monto == 'mayor_menor') {
                $query->orderBy('cuentas_deuda.Saldo_Actual', 'desc');
            }
        }

        // Si no se selecciona ningún orden específico, ordenamos por ID por defecto
        if (!$request->filled('orden_nombre') && !$request->filled('orden_monto')) {
            $query->orderBy('cuentas_deuda.ID_Cuenta', 'asc');
        }

        $cuentas = $query->get();

        // Mandamos los filtros actuales a la vista para que los select no pierdan su valor
        $filtros = [
            'banco' => $request->banco ?? 'Todos',
            'estado' => $request->estado ?? 'Sin Asignar',
            'orden_nombre' => $request->orden_nombre ?? '',
            'orden_monto' => $request->orden_monto ?? ''
        ];

        return view('admin.gestion_deudores', compact('abogados', 'cuentas', 'filtros'));
    }

    public function asignarMasivo(Request $request)
    {
        // 1. Validamos que el administrador haya seleccionado datos
        $request->validate([
            'cuentas' => 'required|array',
            'abogado_id' => 'required|integer'
        ], [
            'cuentas.required' => 'Debes seleccionar al menos una cuenta de la tabla.',
            'abogado_id.required' => 'Debes seleccionar un Abogado Titular del menú inferior.'
        ]);

        try {
            // 2. Actualizamos masivamente la BD (Asignamos el abogado)
            CuentaDeuda::whereIn('ID_Cuenta', $request->cuentas)
                       ->update(['ID_Usuario_Asignado' => $request->abogado_id]);

            // 3. Recargamos la página con mensaje de éxito
            return redirect()->back()->with('success', '¡Cartera asignada correctamente al abogado!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al asignar la cartera: ' . $e->getMessage());
        }
    }
}