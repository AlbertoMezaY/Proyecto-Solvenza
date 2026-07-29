<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImportacionController extends Controller
{
    public function importarExcel(Request $request)
    {
        // 1. Validamos que el archivo venga en la petición y sea del tipo correcto
        $request->validate([
            'archivo_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        // 2. Obtenemos el archivo
        $archivo = $request->file('archivo_excel');

        // 3. Mostramos en pantalla los datos del archivo para confirmar que llegó bien
        dd([
            'ESTADO' => '¡ÉXITO! El archivo llegó al servidor de SOLVENZA.',
            'Nombre Original' => $archivo->getClientOriginalName(),
            'Extensión' => $archivo->extension(),
            'Tamaño (bytes)' => $archivo->getSize(),
            'Ruta Temporal' => $archivo->getRealPath()
        ]);
    }
}