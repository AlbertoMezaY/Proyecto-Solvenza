<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario; // Usamos tu modelo correcto
// use App\Models\Deudor; // Lo usaremos más adelante para la tabla

class DelegacionController extends Controller
{
    public function index(Request $request)
    {
        // Traemos solo a los usuarios activos que son Abogados (ID_Rol = 2)
        $abogados = Usuario::where('ID_Rol', 2)->where('Activo', 1)->get();

        // Por ahora dejamos el arreglo de deudores vacío hasta que conectemos esa tabla
        $deudores = []; 

        return view('admin.gestion_deudores', compact('abogados', 'deudores'));
    }

    public function asignarMasivo(Request $request)
    {
        // Aquí irá la lógica para guardar la asignación
    }
}