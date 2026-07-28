<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisitaCampo;
use App\Models\PromesaPago;
use App\Models\HistorialGestion;
use App\Models\DetalleRuta; // IMPORTANTE: Agregado
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VisitaCampoController extends Controller
{
    /**
     * RF-02, RF-03, RF-09: Registrar una sola visita desde la App Móvil.
     */
    public function registrarVisita(Request $request)
    {
        // 1. Validar datos de entrada
        $validator = Validator::make($request->all(), [
            'id_ruta'          => 'required|exists:rutas_diarias,ID_Ruta',
            'id_cuenta'        => 'required|exists:cuentas_deuda,ID_Cuenta',
            'id_direccion'     => 'required|exists:direcciones,ID_Direccion',
            'resultado'        => 'required|string',
            'latitud_captura'  => 'required|numeric',
            'longitud_captura' => 'required|numeric',
            'foto_evidencia'   => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'notas'            => 'nullable|string',
            'monto_acordado'   => 'required_if:resultado,Promesa de Pago|nullable|numeric',
            'fecha_limite'     => 'required_if:resultado,Promesa de Pago|nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Errores de validación',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            // 2. Procesar la foto de evidencia si existe
            $urlFoto = null;
            if ($request->hasFile('foto_evidencia')) {
                $path = $request->file('foto_evidencia')->store('evidencias', 'public');
                $urlFoto = Storage::url($path);
            }

            // 3. Crear el registro en VISITAS_CAMPO
            $visita = VisitaCampo::create([
                'ID_Ruta'           => $request->id_ruta,
                'ID_Cuenta'         => $request->id_cuenta,
                'ID_Direccion'      => $request->id_direccion,
                'Resultado'         => $request->resultado,
                'URL_Foto_Evidencia'=> $urlFoto,
                'Latitud_Captura'   => $request->latitud_captura,
                'Longitud_Captura'  => $request->longitud_captura,
            ]);

            // 4. Registrar en HISTORIAL_GESTIONES
            HistorialGestion::create([
                'ID_Cuenta'     => $request->id_cuenta,
                'ID_Usuario'    => $request->user()->ID_Usuario,
                'Fecha_Hora'    => now(),
                'Tipo_Contacto' => 'Visita Domiciliaria',
                'Notas'         => $request->notas ?? "Visita registrada con resultado: {$request->resultado}",
            ]);

            // 5. RF-09: Registrar en PROMESAS_PAGO
            if ($request->resultado === 'Promesa de Pago') {
                PromesaPago::create([
                    'ID_Cuenta'     => $request->id_cuenta,
                    'Monto_Acordado'=> $request->monto_acordado,
                    'Fecha_Limite'  => $request->fecha_limite,
                    'Cumplida'      => false,
                ]);
            }

            // 6. NUEVO: Actualizar el estado en la tabla pivote DETALLE_RUTAS
            DetalleRuta::where('ID_Ruta', $request->id_ruta)
                ->where('ID_Cuenta', $request->id_cuenta)
                ->update(['Estado_Visita' => 'Visitado']);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Visita de campo registrada exitosamente.',
                'id_visita' => $visita->ID_Visita
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Ocurrió un error al registrar la visita.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * RF-04: Sincronización masiva desde la app móvil (Modo Offline).
     */
    public function sincronizarMasivo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'visitas' => 'required|array|min:1',
            'visitas.*.id_ruta'          => 'required|integer',
            'visitas.*.id_cuenta'        => 'required|integer',
            'visitas.*.id_direccion'     => 'required|integer',
            'visitas.*.resultado'        => 'required|string',
            'visitas.*.latitud_captura'  => 'required|numeric',
            'visitas.*.longitud_captura' => 'required|numeric',
            'visitas.*.foto_base64'      => 'nullable|string',
            'visitas.*.fecha_hora_local' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Formato de paquete masivo inválido.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $procesados = 0;

        foreach ($request->visitas as $item) {
            DB::beginTransaction();
            try {
                $urlFoto = null;
                if (!empty($item['foto_base64'])) {
                    $imageData = base64_decode($item['foto_base64']);
                    $fileName = 'evidencias/offline_' . uniqid() . '.jpg';
                    Storage::disk('public')->put($fileName, $imageData);
                    $urlFoto = Storage::url($fileName);
                }

                VisitaCampo::create([
                    'ID_Ruta'           => $item['id_ruta'],
                    'ID_Cuenta'         => $item['id_cuenta'],
                    'ID_Direccion'      => $item['id_direccion'],
                    'Resultado'         => $item['resultado'],
                    'URL_Foto_Evidencia'=> $urlFoto,
                    'Latitud_Captura'   => $item['latitud_captura'],
                    'Longitud_Captura'  => $item['longitud_captura'],
                ]);

                HistorialGestion::create([
                    'ID_Cuenta'     => $item['id_cuenta'],
                    'ID_Usuario'    => $request->user()->ID_Usuario,
                    'Fecha_Hora'    => $item['fecha_hora_local'],
                    'Tipo_Contacto' => 'Visita Domiciliaria (Offline)',
                    'Notas'         => $item['notas'] ?? "Visita sincronizada en diferido.",
                ]);

                if ($item['resultado'] === 'Promesa de Pago' && isset($item['monto_acordado'])) {
                    PromesaPago::create([
                        'ID_Cuenta'     => $item['id_cuenta'],
                        'Monto_Acordado'=> $item['monto_acordado'],
                        'Fecha_Limite'  => $item['fecha_limite'],
                        'Cumplida'      => false,
                    ]);
                }

                // NUEVO: Actualizar la pivote en la sincronización diferida
                DetalleRuta::where('ID_Ruta', $item['id_ruta'])
                    ->where('ID_Cuenta', $item['id_cuenta'])
                    ->update(['Estado_Visita' => 'Visitado']);

                DB::commit();
                $procesados++;
            } catch (\Exception $e) {
                DB::rollBack();
            }
        }

        return response()->json([
            'status'     => 'success',
            'message'    => "Se sincronizaron correctamente {$procesados} visitas.",
            'procesados' => $procesados
        ], 200);
    }
}