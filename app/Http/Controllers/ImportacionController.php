<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\CarteraImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class ImportacionController extends Controller
{
    // PASO 1: Recibe el Excel y lo muestra en una tabla (No guarda en BD)
    public function previsualizar(Request $request)
    {
        $request->validate([
            'archivo_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $archivo = $request->file('archivo_excel');
            
            // 1. Guardamos el archivo temporalmente en la carpeta 'temp' de storage
            $rutaArchivoTemporal = $archivo->storeAs('temp', 'cartera_temporal_' . time() . '.' . $archivo->extension());

            // 2. Leemos el archivo usando Excel::toArray para previsualizarlo
            // El [0] es para tomar la primera hoja del Excel
            $datos = Excel::toArray(new CarteraImport, $rutaArchivoTemporal)[0]; 

            // 3. Tomamos solo los primeros 100 registros para no saturar la vista si el Excel es gigante
            $datosMuestra = array_slice($datos, 0, 100);

            // 4. Retornamos una nueva vista pasándole los datos y la ruta del archivo temporal
            return view('admin.previsualizar_cartera', compact('datosMuestra', 'rutaArchivoTemporal'));

        } catch (\Exception $e) {
            return back()->with('error', 'Error al leer el archivo: ' . $e->getMessage());
        }
    }

    // PASO 2: Guarda definitivamente en la BD
    public function procesar(Request $request)
    {
        $request->validate([
            'ruta_archivo' => 'required'
        ]);

        try {
            // 1. Ejecutamos la importación usando el archivo temporal que guardamos en el paso 1
            Excel::import(new CarteraImport, $request->ruta_archivo);

            // 2. Borramos el archivo temporal para no ocupar espacio basura en el servidor
            Storage::delete($request->ruta_archivo);

            return redirect()->route('admin.importar')->with('success', '¡La cartera se guardó en la Base de Datos con éxito!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al guardar en Base de Datos: ' . $e->getMessage());
        }
    }
}