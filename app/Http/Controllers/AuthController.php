<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showAuthForm()
    {
        // Traemos los roles para el formulario de registro
        $roles = Rol::all();
        return view('auth.portal', compact('roles'));
    }

    public function register(Request $request)
    {
        // 1. Validar los datos de entrada
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|string|email|max:255|unique:usuarios,Correo',
            'password' => 'required|string|min:6',
            'id_rol' => 'required|exists:roles,ID_Rol', 
        ]);

        // 2. Crear el usuario encriptando su contraseña
        $usuario = Usuario::create([
            'Nombre' => $request->nombre,
            'Correo' => $request->correo,
            'Password' => Hash::make($request->password),
            'ID_Rol' => $request->id_rol, 
            'Activo' => true,
        ]);

        // 3. Loguear automáticamente al usuario recién registrado
        Auth::login($usuario);

        // 4. Redirección basada en el ID del rol (Nuevo código)
        $idRol = Auth::user()->ID_Rol;

        if ($idRol == 1) { // 1 = Administrador General
            return redirect()->route('admin.dashboard');
        } elseif ($idRol == 2) { // 2 = Abogado Titular
            return redirect()->route('abogado.dashboard');
        }

        // Si es otro rol no contemplado, se va al dashboard normal
        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        // 1. Validar campos
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Intentar autenticar contra la base de datos
        if (Auth::attempt(['Correo' => $request->correo, 'password' => $request->password])) {
            
            // Validar si el usuario está activo antes de dejarlo pasar
            if (!Auth::user()->Activo) {
                Auth::logout();
                return back()->withErrors(['error' => 'Tu usuario se encuentra inactivo. Comunícate con el administrador.']);
            }

            $request->session()->regenerate();

            // 3. Redirección basada en el ID del rol (Nuevo código)
            $idRol = Auth::user()->ID_Rol;

            if ($idRol == 1) { // 1 = Administrador General
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($idRol == 2) { // 2 = Abogado Titular
                return redirect()->intended(route('abogado.dashboard'));
            }

            // Si es otro rol, se va al dashboard normal
            return redirect()->intended(route('dashboard'));
        }

        // Si falla, regresar con error
        return back()->withErrors([
            'error' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}