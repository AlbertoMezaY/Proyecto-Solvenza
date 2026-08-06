<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoEtapasSeeder extends Seeder
{
    public function run()
    {
        $etapas = [
            ['ID_Etapa' => 1, 'Nombre_Etapa' => 'Call Center'],
            ['ID_Etapa' => 2, 'Nombre_Etapa' => 'Domiciliaria'],
            ['ID_Etapa' => 3, 'Nombre_Etapa' => 'Maxima Presion'],
            ['ID_Etapa' => 4, 'Nombre_Etapa' => 'Transaccion'],
            ['ID_Etapa' => 5, 'Nombre_Etapa' => 'Judicial'],
            ['ID_Etapa' => 6, 'Nombre_Etapa' => 'Cierre'],
        ];

        DB::table('catalogo_etapas')->insert($etapas);
    }
}