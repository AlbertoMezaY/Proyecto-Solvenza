<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaDeuda;
use App\Models\CatalogoEstatus;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB; 

class GestionDeudoresController extends Controller
{
    public function index(Request $request)
    {
        // 1. Catálogos para los filtros
        $bancos = CuentaDeuda::select('Banco_Origen')
            ->whereNotNull('Banco_Origen')
            ->where('Banco_Origen', '!=', '')
            ->distinct()
            ->pluck('Banco_Origen');
        
        $estatusList = CatalogoEstatus::all();
        $abogados = Usuario::where('ID_Rol', '!=', 1)->get(); 

        // 2. Consulta Base con ELOQUENT y Cálculos
        $query = CuentaDeuda::with(['deudor', 'usuarioAsignado', 'estatus'])
            ->whereNotNull('ID_Usuario_Asignado')
            ->select(
                'cuentas_deuda.*',
                DB::raw('(cuentas_deuda.Saldo_Actual + COALESCE(cuentas_deuda.Intereses_Simples, 0) + COALESCE(cuentas_deuda.Intereses_Moratorios, 0)) as Deuda_Total_Calculada')
            )
            ->addSelect([
                // Subconsulta para traer el comentario más reciente del historial
                'ultimo_comentario' => DB::table('historial_gestiones')
                    ->select('Comentarios')
                    ->whereColumn('historial_gestiones.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
                    ->orderByDesc('Fecha_Hora') 
                    ->limit(1),
                
                // Subconsulta para traer la fecha y hora de ese mismo comentario
                'fecha_ultimo_comentario' => DB::table('historial_gestiones')
                    ->select('Fecha_Hora') 
                    ->whereColumn('historial_gestiones.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
                    ->orderByDesc('Fecha_Hora')
                    ->limit(1),

                // NUEVO: Subconsulta para obtener la Quita Máxima (el Monto_Descuento más alto)
                // OJO: Si tu tabla no se llama 'quitas', cambia el nombre aquí
                'quita_maxima_calculada' => DB::table('acuerdos_quita') 
                    ->select(DB::raw('MAX(Monto_Descuento)'))
                    ->whereColumn('acuerdos_quita.ID_Cuenta', 'cuentas_deuda.ID_Cuenta'),

                // NUEVO: Subconsulta para obtener la Quita Mínima (el Monto_Descuento más bajo)
                // OJO: Si tu tabla no se llama 'quitas', cambia el nombre aquí
                'quita_minima_calculada' => DB::table('acuerdos_quita') 
                    ->select(DB::raw('MIN(Monto_Descuento)'))
                    ->whereColumn('acuerdos_quita.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
            ]);

        // 3. Filtros
        if ($request->filled('nombre')) {
            $query->whereHas('deudor', function($q) use ($request) {
                $q->where('Nombre_Completo', 'LIKE', '\%' .$request->nombre . '%');
            });
        }

        if ($request->filled('banco') && $request->banco !== 'Todos') {
            $query->where('Banco_Origen', $request->banco);
        }

        if ($request->filled('estatus') && $request->estatus !== 'Todos') {
            $query->where('ID_Estatus', $request->estatus);
        }

        if ($request->filled('abogado') && $request->abogado !== 'Todos') {
            $query->where('ID_Usuario_Asignado', $request->abogado);
        }

        // 4. Ordenamiento
        if (in_array($request->ordenar_por, ['az', 'za'])) {
            $query->join('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
                  ->orderBy('deudores.Nombre_Completo', $request->ordenar_por == 'az' ? 'asc' : 'desc');
        } else {
            switch ($request->ordenar_por) {
                case 'mayor_menor': 
                    $query->orderBy('Deuda_Total_Calculada', 'desc'); 
                    break;
                case 'menor_mayor': 
                    $query->orderBy('Deuda_Total_Calculada', 'asc'); 
                    break;
                default: 
                    $query->orderBy('ID_Cuenta', 'asc'); 
                    break;
            }
        }

        // 5. Paginación
        $cuentas = $query->paginate(15)->appends($request->all());
        $filtros = $request->all();

        return view('admin.gestion_deudores', compact('cuentas', 'bancos', 'estatusList', 'abogados', 'filtros'));
    }

    public function actualizarEstatus(Request $request, $id)
    {
        $request->validate(['estatus_id' => 'required|exists:catalogo_estatus,ID_Estatus']);
        $cuenta = CuentaDeuda::findOrFail($id);
        $cuenta->ID_Estatus = $request->estatus_id;
        $cuenta->save();
        return back()->with('success', 'Estatus de la cuenta actualizado correctamente.');
    }

    public function reasignar(Request $request, $id)
    {
        $request->validate([
            'nuevo_usuario_id' => 'required|exists:usuarios,ID_Usuario',
            'comentario'       => 'required|string|max:1000'
        ]);

        $cuenta = CuentaDeuda::findOrFail($id);
        $estatusActual = $cuenta->ID_Estatus;
        
        $cuenta->ID_Usuario_Asignado = $request->nuevo_usuario_id;
        $cuenta->save();

        DB::table('historial_gestiones')->insert([
            'ID_Cuenta'          => $id,
            'ID_Usuario'         => $request->nuevo_usuario_id,
            'ID_Estatus_Final'   => $estatusActual, 
            'Tipo_Contacto'      => 'Reasignación Administrativa', 
            'Comentarios'        => $request->comentario,
            'created_at'         => now(), 
            'updated_at'         => now(),
        ]);

        return back()->with('success', 'Cuenta reasignada al nuevo usuario y guardada en el historial correctamente.');
    }
}