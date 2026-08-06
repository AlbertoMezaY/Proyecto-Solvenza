<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoBucketsSeeder extends Seeder
{
    public function run()
    {
        $buckets = [
            [
                'ID_Bucket' => 1, 'Nombre_Bucket' => 'bucket 1 de 1 a 30 dias', 
                'Rango_Dias_Min' => 1, 'Rango_Dias_Max' => 30, 
                'Condonacion_Intereses_Min' => 50.00, 'Condonacion_Intereses_Max' => 100.00, 
                'Descuento_Capital_Min' => 0.00, 'Descuento_Capital_Max' => 0.00, 
                'Estrategia_Despacho' => 'Solo se busca que se pongan al corriente. Si hay d...'
            ],
            [
                'ID_Bucket' => 2, 'Nombre_Bucket' => 'bucket 2 de 31 a 60 dias', 
                'Rango_Dias_Min' => 31, 'Rango_Dias_Max' => 60, 
                'Condonacion_Intereses_Min' => 100.00, 'Condonacion_Intereses_Max' => 100.00, 
                'Descuento_Capital_Min' => 0.00, 'Descuento_Capital_Max' => 10.00, 
                'Estrategia_Despacho' => 'Se perdonan los intereses moratorios completos si ...'
            ],
            [
                'ID_Bucket' => 3, 'Nombre_Bucket' => 'bucket 3 de 61 a 90 dias', 
                'Rango_Dias_Min' => 61, 'Rango_Dias_Max' => 90, 
                'Condonacion_Intereses_Min' => 100.00, 'Condonacion_Intereses_Max' => 100.00, 
                'Descuento_Capital_Min' => 15.00, 'Descuento_Capital_Max' => 30.00, 
                'Estrategia_Despacho' => 'Comienza la negociacion real. Se prefiere recupera...'
            ],
            [
                'ID_Bucket' => 4, 'Nombre_Bucket' => 'bucket 4 de 91 a 120 dias', 
                'Rango_Dias_Min' => 91, 'Rango_Dias_Max' => 120, 
                'Condonacion_Intereses_Min' => 100.00, 'Condonacion_Intereses_Max' => 100.00, 
                'Descuento_Capital_Min' => 30.00, 'Descuento_Capital_Max' => 50.00, 
                'Estrategia_Despacho' => 'Etapa Pre-legal. Se ofrecen descuentos agresivos p...'
            ],
            [
                'ID_Bucket' => 5, 'Nombre_Bucket' => 'bucket 5 de 121 a 180 dias', 
                'Rango_Dias_Min' => 121, 'Rango_Dias_Max' => 180, 
                'Condonacion_Intereses_Min' => 100.00, 'Condonacion_Intereses_Max' => 100.00, 
                'Descuento_Capital_Min' => 50.00, 'Descuento_Capital_Max' => 70.00, 
                'Estrategia_Despacho' => 'Ultima llamada. Descuento maximo para evitar lleva...'
            ],
            [
                'ID_Bucket' => 6, 'Nombre_Bucket' => 'castigo mas 180 dias', 
                'Rango_Dias_Min' => 181, 'Rango_Dias_Max' => 9999, 
                'Condonacion_Intereses_Min' => 100.00, 'Condonacion_Intereses_Max' => 100.00, 
                'Descuento_Capital_Min' => 70.00, 'Descuento_Capital_Max' => 85.00, 
                'Estrategia_Despacho' => 'La deuda se considera "perdida". Se acepta casi c...'
            ],
        ];

        DB::table('catalogo_buckets')->insert($buckets);
    }
}