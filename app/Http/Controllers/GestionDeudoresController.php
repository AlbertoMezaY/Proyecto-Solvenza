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

                // Subconsulta para obtener la Quita Máxima (el Monto_Descuento más alto)
                'quita_maxima_calculada' => DB::table('acuerdos_quita') 
                    ->select(DB::raw('MAX(Monto_Descuento)'))
                    ->whereColumn('acuerdos_quita.ID_Cuenta', 'cuentas_deuda.ID_Cuenta'),

                // Subconsulta para obtener la Quita Mínima (el Monto_Descuento más bajo)
                'quita_minima_calculada' => DB::table('acuerdos_quita') 
                    ->select(DB::raw('MIN(Monto_Descuento)'))
                    ->whereColumn('acuerdos_quita.ID_Cuenta', 'cuentas_deuda.ID_Cuenta')
            ]);

        // 3. Filtros
        if ($request->filled('nombre')) {
            $query->whereHas('deudor', function($q) use ($request) {
                // CORRECCIÓN: Se eliminó la barra invertida antes del comodín '%'
                $q->where('Nombre_Completo', 'LIKE', '%' . $request->nombre . '%');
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

    // MÉTODO ACTUALIZADO PARA DESCARGAR EN FORMATO .XLS
    public function exportarHistorialExcel()
    {
        // Consulta para obtener la información con los nombres reales en lugar de IDs
        $gestiones = DB::table('historial_gestiones')
            ->leftJoin('cuentas_deuda', 'historial_gestiones.ID_Cuenta', '=', 'cuentas_deuda.ID_Cuenta')
            ->leftJoin('deudores', 'cuentas_deuda.ID_Deudor', '=', 'deudores.ID_Deudor')
            ->leftJoin('usuarios', 'historial_gestiones.ID_Usuario', '=', 'usuarios.ID_Usuario')
            ->leftJoin('catalogo_estatus as estatus_inicial', 'historial_gestiones.id_estatus_inicial', '=', 'estatus_inicial.ID_Estatus')
            ->leftJoin('catalogo_estatus as estatus_final', 'historial_gestiones.id_estatus_final', '=', 'estatus_final.ID_Estatus')
            ->select(
                'historial_gestiones.ID_Gestion',
                'deudores.Nombre_Completo as Nombre_Deudor',
                'cuentas_deuda.Banco_Origen',
                'usuarios.Nombre as Nombre_Usuario',
                'historial_gestiones.Fecha_Hora',
                'historial_gestiones.Tipo_Contacto',
                'historial_gestiones.comentarios',
                'estatus_inicial.Nombre_Estatus as Estatus_Inicial',
                'estatus_final.Nombre_Estatus as Estatus_Final',
                'historial_gestiones.created_at',
                'historial_gestiones.updated_at'
            )
            ->orderBy('historial_gestiones.Fecha_Hora', 'desc')
            ->get();

        $fileName = 'historial_gestiones_' . date('Y-m-d_H-i-s') . '.xls';

        // Construimos la tabla HTML que Excel leerá como hoja de cálculo
        $html = '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        $html .= '<table border="1" cellpadding="5" cellspacing="0">';
        
        // Encabezados con estilos básicos para Excel
        $html .= '<thead><tr>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">ID Gesti&oacute;n</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Deudor (Cuenta)</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Banco</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Usuario (Gestor)</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Fecha y Hora</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Tipo de Contacto</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Comentarios</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Estatus Inicial</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Estatus Final</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Fecha de Creaci&oacute;n</th>';
        $html .= '<th style="background-color:#16a34a; color:#ffffff; font-weight:bold;">Fecha de Actualizaci&oacute;n</th>';
        $html .= '</tr></thead>';
        
        $html .= '<tbody>';
        
        // Iteramos los datos
        foreach ($gestiones as $row) {
            $html .= '<tr>';
            $html .= '<td>' . $row->ID_Gestion . '</td>';
            $html .= '<td>' . ($row->Nombre_Deudor ?? 'N/A') . '</td>';
            $html .= '<td>' . ($row->Banco_Origen ?? 'N/A') . '</td>';
            $html .= '<td>' . ($row->Nombre_Usuario ?? 'N/A') . '</td>';
            $html .= '<td>' . $row->Fecha_Hora . '</td>';
            $html .= '<td>' . $row->Tipo_Contacto . '</td>';
            $html .= '<td>' . $row->comentarios . '</td>';
            $html .= '<td>' . ($row->Estatus_Inicial ?? 'N/A') . '</td>';
            $html .= '<td>' . ($row->Estatus_Final ?? 'N/A') . '</td>';
            $html .= '<td>' . $row->created_at . '</td>';
            $html .= '<td>' . $row->updated_at . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        // Retornamos la respuesta forzando los headers para Excel
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}