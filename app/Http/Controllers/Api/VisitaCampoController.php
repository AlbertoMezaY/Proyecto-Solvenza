<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisitaCampo;
use App\Models\EvidenciaVisita;
use App\Models\HistorialGestion;
use App\Models\DetalleRuta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VisitaCampoController extends Controller
{
    /**
     * RF-02, RF-03: Registrar una sola visita desde la App Móvil.
     */
    public function registrarVisita(Request $request)
    {
        // 1. Validar datos de entrada (Sin monto_acordado ni fecha_limite)
        $validator = Validator::make($request->all(), [
            'id_ruta'          => 'required|exists:rutas_diarias,ID_Ruta',
            'id_cuenta'        => 'required|exists:cuentas_deuda,ID_Cuenta',
            'id_direccion'     => 'required|exists:direcciones,ID_Direccion',
            'resultado'        => 'required|string',
            'latitud_captura'  => 'required|numeric',
            'longitud_captura' => 'required|numeric',
            'observaciones'    => 'nullable|string',
            
            // Archivos de evidencia
            'firma_digital'     => 'nullable|image|mimes:png,jpg,jpeg|max:5120',
            'fotos_evidencia'   => 'nullable|array',
            'fotos_evidencia.*' => 'image|mimes:jpeg,png,jpg|max:5120',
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
            // 2. Guardar archivo de Firma Digital si fue enviada
            $urlFirma = null;
            if ($request->hasFile('firma_digital')) {
                $pathFirma = $request->file('firma_digital')->store('evidencias/firmas', 'public');
                $urlFirma = Storage::url($pathFirma);
            }

            // 3. Crear el registro en VISITAS_CAMPO
            $visita = VisitaCampo::create([
                'ID_Ruta'           => $request->id_ruta,
                'ID_Cuenta'         => $request->id_cuenta,
                'ID_Direccion'      => $request->id_direccion,
                'Resultado'         => $request->resultado,
                'URL_Firma_Digital' => $urlFirma,
                'Observaciones'     => $request->observaciones,
                'Latitud_Captura'   => $request->latitud_captura,
                'Longitud_Captura'  => $request->longitud_captura,
            ]);

            // 4. Guardar Fotos de Evidencia usando la columna real 'URL_Foto'
            if ($request->hasFile('fotos_evidencia')) {
                foreach ($request->file('fotos_evidencia') as $foto) {
                    $pathFoto = $foto->store('evidencias/fotos', 'public');
                    $urlFoto = Storage::url($pathFoto);

                    EvidenciaVisita::create([
                        'ID_Visita'      => $visita->ID_Visita,
                        'Tipo_Evidencia' => 'FOTO',
                        'URL_Foto'       => $urlFoto, // <-- Corregido a URL_Foto
                    ]);
                }
            }

            // 5. Registrar en HISTORIAL_GESTIONES
            HistorialGestion::create([
                'ID_Cuenta'     => $request->id_cuenta,
                'ID_Usuario'    => $request->user()->ID_Usuario,
                'Fecha_Hora'    => now(),
                'Tipo_Contacto' => 'Visita Domiciliaria',
                'Notas'         => $request->observaciones ?? "Visita registrada con resultado: {$request->resultado}",
            ]);

            // 6. Actualizar el estado en la tabla pivote DETALLE_RUTAS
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
            'visitas'                     => 'required|array|min:1',
            'visitas.*.id_ruta'           => 'required|integer',
            'visitas.*.id_cuenta'         => 'required|integer',
            'visitas.*.id_direccion'      => 'required|integer',
            'visitas.*.resultado'         => 'required|string',
            'visitas.*.latitud_captura'   => 'required|numeric',
            'visitas.*.longitud_captura'  => 'required|numeric',
            'visitas.*.fecha_hora_local'  => 'required|date',
            'visitas.*.firma_base64'      => 'nullable|string',
            'visitas.*.fotos_base64'      => 'nullable|array',
            'visitas.*.fotos_base64.*'    => 'string',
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
                // 1. Procesar Firma Base64 (Offline)
                $urlFirma = null;
                if (!empty($item['firma_base64'])) {
                    $imageData = base64_decode($item['firma_base64']);
                    $fileName = 'evidencias/firmas/offline_firma_' . uniqid() . '.png';
                    Storage::disk('public')->put($fileName, $imageData);
                    $urlFirma = Storage::url($fileName);
                }

                // 2. Crear Visita
                $visita = VisitaCampo::create([
                    'ID_Ruta'           => $item['id_ruta'],
                    'ID_Cuenta'         => $item['id_cuenta'],
                    'ID_Direccion'      => $item['id_direccion'],
                    'Resultado'         => $item['resultado'],
                    'URL_Firma_Digital' => $urlFirma,
                    'Observaciones'     => $item['observaciones'] ?? null,
                    'Latitud_Captura'   => $item['latitud_captura'],
                    'Longitud_Captura'  => $item['longitud_captura'],
                ]);

                // 3. Procesar Fotos Base64 (Offline)
                if (!empty($item['fotos_base64']) && is_array($item['fotos_base64'])) {
                    foreach ($item['fotos_base64'] as $base64Foto) {
                        $imageData = base64_decode($base64Foto);
                        $fileName = 'evidencias/fotos/offline_foto_' . uniqid() . '.jpg';
                        Storage::disk('public')->put($fileName, $imageData);

                        EvidenciaVisita::create([
                            'ID_Visita'      => $visita->ID_Visita,
                            'Tipo_Evidencia' => 'FOTO',
                            'URL_Foto'       => Storage::url($fileName), // <-- Corregido
                        ]);
                    }
                }

                // 4. Historial
                HistorialGestion::create([
                    'ID_Cuenta'     => $item['id_cuenta'],
                    'ID_Usuario'    => $request->user()->ID_Usuario,
                    'Fecha_Hora'    => $item['fecha_hora_local'],
                    'Tipo_Contacto' => 'Visita Domiciliaria (Offline)',
                    'Notas'         => $item['observaciones'] ?? "Visita sincronizada en diferido.",
                ]);

                // 5. Actualizar Pivote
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