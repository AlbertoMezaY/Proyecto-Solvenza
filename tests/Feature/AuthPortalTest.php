<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Usuario; 
use App\Models\Rol;  

class AuthPortalTest extends TestCase
{
    use RefreshDatabase; 

    /**
     * TH-01 & TH-02: Prueba de Humo y Conexión
     * Verifica que la vista del portal responda con un HTTP 200 OK
     */
    public function test_el_portal_de_autenticacion_carga_correctamente(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('SOLVENZA');
        $response->assertSee('Iniciar Sesión');
        $response->assertSee('Registrarse');
    }

    /**
     * TF-02: Prueba Funcional de Login
     * Verifica que un usuario con credenciales correctas pueda autenticarse.
     */
    public function test_usuario_puede_iniciar_sesion_con_credenciales_validas(): void
    {
        // 1. Creamos o buscamos el Rol
        $rol = Rol::firstOrCreate(
            ['ID_Rol' => 1],
            ['Nombre_Rol' => 'Administrador']
        );

        // 2. Usamos 'Password' (con P mayúscula) para que coincida con la columna
        $usuario = Usuario::create([
            'Nombre'   => 'Usuario Prueba',
            'Correo'   => 'cobrador@solvenza.com',
            'Password' => bcrypt('password123'), // <-- Aquí el cambio clave
            'ID_Rol'   => $rol->ID_Rol ?? 1,
        ]);

        // 3. Enviamos la petición POST de inicio de sesión
        $response = $this->post(route('login.auth'), [
            'correo'   => 'cobrador@solvenza.com',
            'password' => 'password123',
        ]);

        // 4. Verificaciones de éxito
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($usuario);
    }

    /**
     * TS-01 & TNF-01: Prueba de Seguridad y Usabilidad
     * Verifica que si las credenciales fallan, se muestren los errores en la pantalla.
     */
    public function test_muestra_error_cuando_las_credenciales_son_incorrectas(): void
    {
        $response = $this->post(route('login.auth'), [
            'correo' => 'usuario_falso@solvenza.com',
            'password' => 'contrasena_erronea',
        ]);

        // La sesión debe tener errores y no debe autenticar
        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    /**
     * TS-03: Prueba de Seguridad en Rutas Protegidas
     * Verifica que un usuario invitado (sin logear) sea rebotado al intentar acceder al dashboard.
     */
    public function test_usuario_no_autenticado_no_puede_acceder_al_dashboard(): void
    {
        $response = $this->get('/dashboard');

        // Debe ser redirigido a la vista de login
        $response->assertRedirect('/login');
    }
}
