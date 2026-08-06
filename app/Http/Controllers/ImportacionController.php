<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\CarteraImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class ImportacionController extends Controller
{
    // PASO 1: Recibe el Excel y lo muestra en una tabla
    public function previsualizar(Request $request)
    {
        $request->validate([
            'archivo_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $archivo = $request->file('archivo_excel');
            
            // Guardamos el archivo temporalmente
            $rutaArchivoTemporal = $archivo->storeAs('temp', 'cartera_temporal_' . time() . '.' . $archivo->extension());

            // Leemos el archivo para previsualizar (primera hoja)
            $datos = Excel::toArray(new CarteraImport, $rutaArchivoTemporal)[0]; 

            // Tomamos solo los primeros 100 registros
            $datosMuestra = array_slice($datos, 0, 100);

            return view('admin.previsualizar_cartera', compact('datosMuestra', 'rutaArchivoTemporal'));

        } catch (\Exception $e) {
            // REDIRECCIÓN CORREGIDA PARA QUE MUESTRE EL ERROR
            return redirect()->route('admin.importar')->with('error', 'Error al leer el archivo: ' . $e->getMessage());
        }
    }

    // PASO 2: Guarda definitivamente en la BD
    public function procesar(Request $request)
    {
        $request->validate([
            'ruta_archivo' => 'required'
        ]);

        try {
            // Ejecutamos la importación usando el archivo temporal
            Excel::import(new CarteraImport, $request->ruta_archivo);

            // Borramos el archivo temporal
            Storage::delete($request->ruta_archivo);

            // ÉXITO
            return redirect()->route('admin.importar')->with('success', '¡La cartera se procesó y guardó en la Base de Datos con éxito!');

        } catch (\Exception $e) {
            // REDIRECCIÓN CORREGIDA: Mandamos directamente a la vista con el error real
            Storage::delete($request->ruta_archivo); // Limpiamos la basura por si falla
            return redirect()->route('admin.importar')->with('error', 'Error al guardar en BD: ' . $e->getMessage() . '. Revisa que el Excel no tenga celdas rotas.');
        }
    }
}