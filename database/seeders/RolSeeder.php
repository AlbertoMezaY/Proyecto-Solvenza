<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['Nombre_Rol' => 'Administrador General'],
            ['Nombre_Rol' => 'Abogado Titular'],
            ['Nombre_Rol' => 'Gestor de Cobranza'],
        ];

        foreach ($roles as $rol) {
            Rol::create($rol);
        }
    }
}