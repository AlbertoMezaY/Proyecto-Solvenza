<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario; // Asegúrate de importar tu modelo
use Illuminate\Support\Facades\Hash; // Para encriptar la contraseña

class GestionUsuarioController extends Controller
{
    // Función para mostrar la vista con la tabla
    public function index()
    {
        // Traemos todos los usuarios registrados
        $usuarios = Usuario::all(); 
        return view('admin.gestion_usuarios', compact('usuarios'));
    }

    // Función para guardar un nuevo usuario desde el modal
    public function store(Request $request)
    {
        // 1. Validar que la información esté completa
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:usuarios,Correo', // Valida que el correo no exista ya
            'password' => 'required|min:6',
            'id_rol' => 'required|integer'
        ], [
            'correo.unique' => 'Este correo ya está registrado en el sistema.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.'
        ]);

        try {
            // 2. Guardar en la Base de Datos
            $usuario = new Usuario();
            $usuario->Nombre = $request->nombre;
            $usuario->Correo = $request->correo; 
            $usuario->password = Hash::make($request->password); // Encriptación obligatoria
            $usuario->ID_Rol = $request->id_rol;
            $usuario->Activo = 1; // 1 = Activo por defecto
            $usuario->save();

            // 3. Redirigir con éxito
            return redirect()->back()->with('success', '¡Usuario registrado correctamente!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocurrió un error al guardar: ' . $e->getMessage());
        }
    }

    // Función para actualizar un usuario existente
    public function update(Request $request, $id)
    {
        // Validamos los datos corrigiendo la llave primaria a 'ID_Usuario' para evitar el error SQL
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:usuarios,Correo,' . $id . ',ID_Usuario', 
            'id_rol' => 'required|integer'
        ]);

        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->Nombre = $request->nombre;
            $usuario->Correo = $request->correo;
            $usuario->ID_Rol = $request->id_rol;
            
            // Si el usuario escribió una nueva contraseña en el modal, la actualizamos.
            if ($request->filled('password')) {
                $usuario->password = Hash::make($request->password);
            }
            
            $usuario->save();

            return redirect()->back()->with('success', '¡Usuario actualizado correctamente!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    // Función para eliminar un usuario
    public function destroy($id)
    {
        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->delete();
            
            return redirect()->back()->with('success', '¡Usuario eliminado del sistema!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}