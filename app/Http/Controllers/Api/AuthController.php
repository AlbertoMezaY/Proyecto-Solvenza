<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * RF-11: Autenticación de notificador en campo
     */
    public function login(Request $request)
    {
        // Normalizar correo para evitar fallos por autocorrección de Android
        $correoInput = trim(strtolower($request->input('correo', '')));
        $passwordInput = $request->input('password', '');

        // Sobrescribir en la request para la validación
        $request->merge([
            'correo' => $correoInput,
        ]);

        // 1. Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'correo'   => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Faltan campos obligatorios',
                'errors'  => $validator->errors()
            ], 422);
        }

        // 2. Buscar al usuario en la base de datos (insensible a mayúsculas/minúsculas)
        $usuario = Usuario::whereRaw('LOWER(Correo) = ?', [$correoInput])->first();

        // 3. Validar credenciales y estatus activo
        if (!$usuario || !Hash::check($passwordInput, $usuario->Password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        if (!$usuario->Activo) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Cuenta suspendida o inactiva. Contacte al administrador.'
            ], 403);
        }

        // 4. Generar el Token de Sanctum para el dispositivo móvil
        $token = $usuario->createToken('token_notificador_app')->plainTextToken;

        // 5. Responder JSON estructurado
        return response()->json([
            'status'  => 'success',
            'message' => 'Inicio de sesión exitoso',
            'token'   => $token,
            'user'    => [
                'id_usuario' => $usuario->ID_Usuario,
                'nombre'     => $usuario->Nombre,
                'correo'     => $usuario->Correo,
                'id_rol'     => $usuario->ID_Rol
            ]
        ], 200);
    }

    /**
     * Cierre de sesión (Invalida el token)
     */
    public function logout(Request $request)
    {
        // Revocar el token que se usó para autenticar la petición
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Sesión cerrada correctamente'
        ], 200);
    }

    public function perfil(Request $request)
    {
        $usuario = $request->user();

        return response()->json([
            'id_usuario' => $usuario->ID_Usuario ?? $usuario->id,
            'nombre'     => $usuario->Nombre ?? $usuario->name ?? 'Sin Nombre',
            'correo'     => $usuario->Correo ?? $usuario->email ?? '',
            'id_rol'     => $usuario->ID_Rol ?? $usuario->id_rol ?? 1,
            'activo'     => (bool) ($usuario->Activo ?? $usuario->activo ?? true),
        ], 200);
    }
}