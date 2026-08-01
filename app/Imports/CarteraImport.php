<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Importante para leer los encabezados
use Illuminate\Support\Facades\DB; // Importante para hacer las inserciones

class CarteraImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {
        // Iteramos sobre cada fila del Excel
        foreach ($rows as $row) {
            
            // 1. Insertamos al deudor y CAPTURAMOS el ID automático que le asigna MySQL
            $idDeudor = DB::table('deudores')->insertGetId([
                'Nombre_Completo'    => $row['nombre_completo'],
                'RFC_CURP'           => $row['rfc_curp'],
                'Telefono_Principal' => $row['telefono_principal'],
                'Correo'             => $row['correo'],
                'Calle_Numero'       => $row['calle_numero'],
                'Colonia'            => $row['colonia'],
                'CP'                 => $row['cp'],
                'Latitud'            => $row['latitud'],
                'Longitud'           => $row['longitud'],
                'created_at'         => now(),
                'updated_at'         => now(),
            ], 'ID_Deudor'); 

            // 2. Insertamos la cuenta usando el ID que acabamos de capturar
            DB::table('cuentas_deuda')->insert([
                'ID_Deudor'            => $idDeudor, 
                'Banco_Origen'         => $row['banco_origen'],
                'Monto_Original'       => $row['monto_original'],
                'Saldo_Actual'         => $row['saldo_actual'],
                'Saldo_Vencido'        => $row['saldo_vencido'],
                'Intereses_Simples'    => $row['intereses_simples'],
                'Intereses_Moratorios' => $row['intereses_moratorios'],
                'Dias_Mora'            => $row['dias_mora'],
                'Bucket_Mora'          => $row['bucket_mora'],
                'Numero_Tarjeta'       => $row['numero_tarjeta'],
                'Tipo_Tarjeta'         => $row['tipo_tarjeta'],
                
                // Campos vacíos
                'ID_Usuario_Asignado'  => null,
                'ID_Estatus'           => null,
                'Estatus_Descripcion'  => null,
                
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);
        }
    }
}