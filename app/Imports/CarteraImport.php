<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CarteraImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {

            $estatusInicial = DB::table('catalogo_estatus')
            ->leftJoin('catalogo_etapas', 'catalogo_estatus.ID_Etapa', '=', 'catalogo_etapas.ID_Etapa')
            ->select('catalogo_estatus.Nombre_Estatus', 'catalogo_etapas.Nombre_Etapa')
            ->where('catalogo_estatus.ID_Estatus', 1)
            ->first();

            $nombreEstatus  = $estatusInicial ? $estatusInicial->Nombre_Estatus : 'Sin Gestionar';
            // Ahora buscamos "Nombre_Etapa" de la nueva tabla unida
            $etapaEstatus   = $estatusInicial ? $estatusInicial->Nombre_Etapa : 'Call Center';

            $catalogoBuckets = DB::table('catalogo_buckets')->get();

        DB::beginTransaction();

        try {
            foreach ($rows as $index => $row) {
                
                // Si la fila está completamente vacía (sin nombre ni saldo), la saltamos
                if (!isset($row['nombre_cliente']) && !isset($row['nombre_completo']) && !isset($row['saldo_actual'])) {
                    continue;
                }

                // EXTRACCIÓN ROBUSTA (A prueba de errores si cambian los nombres de columnas en el Excel)
                $nombreCompleto = $row['nombre_completo'] ?? $row['nombre_cliente'] ?? $row['nombre'] ?? 'Sin Nombre';
                $rfcCurp        = $row['rfc_curp'] ?? $row['rfc'] ?? $row['curp'] ?? null;
                $telefono       = $row['telefono_principal'] ?? $row['telefono'] ?? null;
                $correo         = $row['correo'] ?? $row['email'] ?? null;
                
                $calleNumero    = $row['calle_numero'] ?? $row['calle'] ?? 'Sin dirección';
                $colonia        = $row['colonia'] ?? null;
                $cp             = $row['cp'] ?? $row['codigo_postal'] ?? null;
                $latitud        = $row['latitud'] ?? null;
                $longitud       = $row['longitud'] ?? null;

                $bancoOrigen    = $row['banco_origen'] ?? $row['banco'] ?? 'Desconocido';
                $montoOriginal  = floatval($row['monto_original'] ?? 0);
                $saldoActual    = floatval($row['saldo_actual'] ?? 0);
                $saldoVencido   = floatval($row['saldo_vencido'] ?? 0);
                $interesesSim   = floatval($row['intereses_simples'] ?? 0);
                $interesesMora  = floatval($row['intereses_moratorios'] ?? 0);
                
                $tasaOrdinaria  = floatval($row['tasa_interes_ordinaria'] ?? 0);
                $tasaMoratoria  = floatval($row['tasa_interes_moratoria'] ?? 0);
                $frecuenciaTasa = $row['frecuencia_tasa'] ?? 'Anual';

                $diasMora       = intval($row['dias_mora'] ?? 0);
                $numeroTarjeta  = $row['numero_tarjeta'] ?? $row['tarjeta'] ?? null;
                $tipoTarjeta    = $row['tipo_tarjeta'] ?? null;

                // Formateo de Fecha
                $fechaCalculoRaw = $row['fecha_ultimo_calculo'] ?? null;
                $fechaUltimoCalculo = null;
                if (!empty($fechaCalculoRaw)) {
                    if (is_numeric($fechaCalculoRaw)) {
                        $fechaUltimoCalculo = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fechaCalculoRaw)->format('Y-m-d');
                    } else {
                        $fechaUltimoCalculo = date('Y-m-d', strtotime($fechaCalculoRaw));
                    }
                }

                $bucketAsignado = null;
                $idBucket = null;

                foreach ($catalogoBuckets as $bucket) {
                    if ($diasMora >= $bucket->Rango_Dias_Min && $diasMora <= $bucket->Rango_Dias_Max) {
                        $bucketAsignado = $bucket;
                        $idBucket = $bucket->ID_Bucket;
                        break;
                    }
                }

                // A. Insertamos Deudor
                $idDeudor = DB::table('deudores')->insertGetId([
                    'Nombre_Completo'    => $nombreCompleto,
                    'RFC_CURP'           => $rfcCurp,
                    'Telefono_Principal' => $telefono,
                    'Correo'             => $correo,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ], 'ID_Deudor'); 

                // B. Insertamos Dirección
                DB::table('direcciones')->insert([
                    'ID_Deudor'    => $idDeudor,
                    'Calle_Numero' => $calleNumero,
                    'Colonia'      => $colonia,
                    'CP'           => $cp,
                    'Latitud'      => $latitud,
                    'Longitud'     => $longitud,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                // C. Insertamos Cuenta
                $idCuenta = DB::table('cuentas_deuda')->insertGetId([
                    'ID_Deudor'              => $idDeudor, 
                    'Banco_Origen'           => $bancoOrigen,
                    'Monto_Original'         => $montoOriginal,
                    'Saldo_Actual'           => $saldoActual,
                    'Saldo_Vencido'          => $saldoVencido,
                    'Intereses_Simples'      => $interesesSim,
                    'Intereses_Moratorios'   => $interesesMora,
                    'Dias_Mora'              => $diasMora,
                    'Tasa_Interes_Ordinaria' => $tasaOrdinaria,
                    'Tasa_Interes_Moratoria' => $tasaMoratoria,
                    'Frecuencia_Tasa'        => $frecuenciaTasa,
                    'Fecha_Ultimo_Calculo'   => $fechaUltimoCalculo,
                    'ID_Bucket'              => $idBucket, 
                    'Numero_Tarjeta'         => $numeroTarjeta,
                    'Tipo_Tarjeta'           => $tipoTarjeta,
                    'ID_Usuario_Asignado'    => null,
                    'ID_Estatus'             => 1, 
                    'Estatus_Descripcion'    => $nombreEstatus,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ], 'ID_Cuenta');

                // D. Generamos Acuerdos de Quita
                if ($bucketAsignado) {
                    $interesesTotales = $interesesSim + $interesesMora;
                    $intMin = floatval($bucketAsignado->Condonacion_Intereses_Min);
                    $intMax = floatval($bucketAsignado->Condonacion_Intereses_Max);
                    $capMin = floatval($bucketAsignado->Descuento_Capital_Min);
                    $capMax = floatval($bucketAsignado->Descuento_Capital_Max);

                    $opciones = [];

                    if ($capMax == 0) {
                        $opciones[] = ['tipo' => 'interes', 'porcentaje' => $intMin];
                        if ($intMax > $intMin) {
                            $opciones[] = ['tipo' => 'interes', 'porcentaje' => $intMax];
                        }
                    } else {
                        $opciones[] = ['tipo' => 'capital', 'porcentaje' => $capMin];
                        if ($capMax > $capMin) {
                            $opciones[] = ['tipo' => 'capital', 'porcentaje' => $capMax];
                        }
                    }

                    $acuerdosAInsertar = [];
                    foreach ($opciones as $opcion) {
                        $montoACobrar = 0;
                        if ($opcion['tipo'] === 'interes') {
                            $interesesConDescuento = $interesesTotales * (1 - ($opcion['porcentaje'] / 100));
                            $montoACobrar = $saldoActual + $interesesConDescuento;
                        } else {
                            $capitalConDescuento = $saldoActual * (1 - ($opcion['porcentaje'] / 100));
                            $montoACobrar = $capitalConDescuento;
                        }

                        $acuerdosAInsertar[] = [
                            'ID_Cuenta'              => $idCuenta,
                            'Monto_Descuento'         => round($montoACobrar, 2),
                            'Porcentaje'             => $opcion['porcentaje'],
                            'Archivo_Carta_Convenio' => null,
                            'created_at'             => now(),
                            'updated_at'             => now(),
                        ];
                    }

                    if (!empty($acuerdosAInsertar)) {
                        DB::table('acuerdos_quita')->insert($acuerdosAInsertar);
                    }
                }

                // E. Historial
                DB::table('historial_gestiones')->insert([
                    'ID_Cuenta'          => $idCuenta,
                    'ID_Usuario'         => Auth::id() ?? 1,
                    'Tipo_Contacto'      => $etapaEstatus,
                    'Comentarios'        => 'Carga masiva inicial de cartera desde sistema.',
                    'id_estatus_inicial' => null,
                    'id_estatus_final'   => 1, 
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}