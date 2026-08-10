<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisitaCampo;
use App\Models\EvidenciaVisita;
use App\Models\HistorialGestion;
use App\Models\CuentaDeuda;
use App\Models\DetalleRuta;
use App\Models\CatalogoEstatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class VisitaCampoController extends Controller
{
    /**
     * RF-02, RF-03: Registrar una visita en campo, actualizar estatus de la cuenta y generar Acuse PDF.
     */
    public function registrarVisita(Request $request)
    {
        // 1. Validar datos de entrada
        $validator = Validator::make($request->all(), [
            'id_detalle'       => 'required|exists:detalle_rutas,ID_Detalle',
            'id_direccion'     => 'required|exists:direcciones,ID_Direccion',
            'id_resultado'     => 'required|exists:catalogo_estatus,ID_Estatus', // 11=Carta Entregada, 12=No Localizado, etc.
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
            // Cargar el detalle de la ruta y la cuenta asociada
            $detalle = DetalleRuta::with('cuenta')->findOrFail($request->id_detalle);
            $cuenta = $detalle->cuenta;

            $estatusInicial = $cuenta->ID_Estatus;
            $estatusFinal = $request->id_resultado;

            // Consultar el nombre del nuevo estatus para guardar en Estatus_Descripcion
            $nuevoEstatus = CatalogoEstatus::find($estatusFinal);
            $nombreEstatus = $nuevoEstatus ? $nuevoEstatus->Nombre_Estatus : 'Actualizado';

            // 2. Crear el registro en VISITAS_CAMPO (Estructura real de la migración)
            $visita = VisitaCampo::create([
                'ID_Detalle'        => $detalle->ID_Detalle,
                'ID_Direccion'      => $request->id_direccion,
                'ID_Resultado'      => $estatusFinal,
                'URL_Firma_Digital' => null,
                'Observaciones'     => $request->observaciones,
                'Latitud_Captura'   => $request->latitud_captura,
                'Longitud_Captura'  => $request->longitud_captura,
            ]);

            // 3. Guardar Fotos de Evidencia
            if ($request->hasFile('fotos_evidencia')) {
                foreach ($request->file('fotos_evidencia') as $foto) {
                    $pathFoto = $foto->store('evidencias/fotos', 'public');

                    EvidenciaVisita::create([
                        'ID_Visita'      => $visita->ID_Visita,
                        'Tipo_Evidencia' => 'FOTO',
                        'URL_Foto'       => Storage::url($pathFoto),
                    ]);
                }
            }

            // 4. Generar PDF de Acuse de Visita con Firma (si aplica)
            if ($request->hasFile('firma_digital')) {
                $fileFirma = $request->file('firma_digital');
                $mimeType = $fileFirma->getClientOriginalExtension();
                $firmaContent = file_get_contents($fileFirma->getRealPath());
                $firmaBase64 = 'data:image/' . $mimeType . ';base64,' . base64_encode($firmaContent);

                // Obtener Monto_Descuento desde la tabla acuerdos_quita
                $montoDescuento = 0.00;
                if ($detalle->ID_Quita) {
                    $montoDescuento = DB::table('acuerdos_quita')
                        ->where('ID_Quita', $detalle->ID_Quita)
                        ->value('Monto_Descuento') ?? 0.00;
                }

                $pdf = Pdf::loadView('pdf.acuse_visita', [
                    'visita'         => $visita,
                    'cuenta'         => $cuenta,
                    'firmaBase64'    => $firmaBase64,
                    'montoDescuento' => $montoDescuento
                ]);

                $pdfFileName = 'evidencias/acuses/acuse_visita_' . $visita->ID_Visita . '.pdf';
                Storage::disk('public')->put($pdfFileName, $pdf->output());

                $visita->update([
                    'URL_Firma_Digital' => Storage::url($pdfFileName)
                ]);
            }

            // 5. Actualizar la cuenta del deudor al nuevo estatus
            $cuenta->update([
                'ID_Estatus'          => $estatusFinal,
                'Estatus_Descripcion' => $nombreEstatus
            ]);

            // 6. Registrar en HISTORIAL_GESTIONES
            HistorialGestion::create([
                'ID_Cuenta'          => $cuenta->ID_Cuenta,
                'ID_Usuario'         => $request->user()->ID_Usuario,
                'Fecha_Hora'         => now(),
                'Tipo_Contacto'      => 'Domiciliaria',
                'comentarios'        => $request->observaciones ?? "Visita en campo realizada [Capturado desde App Móvil]",
                'id_estatus_inicial' => $estatusInicial,
                'id_estatus_final'   => $estatusFinal,
            ]);

            // 7. Marcar el detalle de la ruta como visitado
            $detalle->update([
                'Estado_Visita' => 'Visitado'
            ]);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Visita de campo, evidencias y gestión registradas exitosamente.',
                'id_visita' => $visita->ID_Visita,
                'url_pdf'   => $visita->URL_Firma_Digital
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
     * RF-04: Sincronización masiva desde la app móvil (Modo Offline)
     */
    public function sincronizarMasivo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'visitas'                     => 'required|array|min:1',
            'visitas.*.id_detalle'        => 'required|integer|exists:detalle_rutas,ID_Detalle',
            'visitas.*.id_direccion'      => 'required|integer',
            'visitas.*.id_resultado'      => 'required|integer',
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
                $detalle = DetalleRuta::with('cuenta')->find($item['id_detalle']);
                if (!$detalle) continue;

                $cuenta = $detalle->cuenta;
                $estatusInicial = $cuenta?->ID_Estatus;
                $estatusFinal = $item['id_resultado'];

                $nuevoEstatus = CatalogoEstatus::find($estatusFinal);
                $nombreEstatus = $nuevoEstatus ? $nuevoEstatus->Nombre_Estatus : 'Actualizado';

                // 1. Crear registro base de la visita
                $visita = VisitaCampo::create([
                    'ID_Detalle'        => $detalle->ID_Detalle,
                    'ID_Direccion'      => $item['id_direccion'],
                    'ID_Resultado'      => $estatusFinal,
                    'URL_Firma_Digital' => null,
                    'Observaciones'     => $item['observaciones'] ?? null,
                    'Latitud_Captura'   => $item['latitud_captura'],
                    'Longitud_Captura'  => $item['longitud_captura'],
                ]);

                // 2. Procesar Fotos Base64
                if (!empty($item['fotos_base64']) && is_array($item['fotos_base64'])) {
                    foreach ($item['fotos_base64'] as $base64Foto) {
                        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Foto));
                        $fileName = 'evidencias/fotos/offline_foto_' . uniqid() . '.jpg';
                        Storage::disk('public')->put($fileName, $imageData);

                        EvidenciaVisita::create([
                            'ID_Visita'      => $visita->ID_Visita,
                            'Tipo_Evidencia' => 'FOTO',
                            'URL_Foto'       => Storage::url($fileName),
                        ]);
                    }
                }

                // 3. Si hay Firma Base64, generar PDF
                if (!empty($item['firma_base64'])) {
                    $firmaSrc = $item['firma_base64'];
                    if (!str_contains($firmaSrc, 'data:image')) {
                        $firmaSrc = 'data:image/png;base64,' . $firmaSrc;
                    }

                    // Obtener Monto_Descuento desde la tabla acuerdos_quita
                    $montoDescuento = 0.00;
                    if ($detalle->ID_Quita) {
                        $montoDescuento = DB::table('acuerdos_quita')
                            ->where('ID_Quita', $detalle->ID_Quita)
                            ->value('Monto_Descuento') ?? 0.00;
                    }

                    $pdf = Pdf::loadView('pdf.acuse_visita', [
                        'visita'         => $visita,
                        'cuenta'         => $cuenta,
                        'firmaBase64'    => $firmaSrc,
                        'montoDescuento' => $montoDescuento
                    ]);

                    $pdfFileName = 'evidencias/acuses/offline_acuse_' . $visita->ID_Visita . '_' . uniqid() . '.pdf';
                    Storage::disk('public')->put($pdfFileName, $pdf->output());

                    $visita->update([
                        'URL_Firma_Digital' => Storage::url($pdfFileName)
                    ]);
                }

                // 4. Actualizar estatus en la cuenta
                if ($cuenta) {
                    $cuenta->update([
                        'ID_Estatus'          => $estatusFinal,
                        'Estatus_Descripcion' => $nombreEstatus
                    ]);
                }

                // 5. Historial de Gestión
                HistorialGestion::create([
                    'ID_Cuenta'          => $cuenta->ID_Cuenta,
                    'ID_Usuario'         => $request->user()->ID_Usuario,
                    'Fecha_Hora'         => $item['fecha_hora_local'],
                    'Tipo_Contacto'      => 'Domiciliaria',
                    'comentarios'        => $item['observaciones'] ?? "Visita sincronizada en diferido desde App Móvil.",
                    'id_estatus_inicial' => $estatusInicial,
                    'id_estatus_final'   => $estatusFinal,
                ]);

                // 6. Actualizar Detalle Ruta
                $detalle->update(['Estado_Visita' => 'Visitado']);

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

    /**
     * Consultar historial de visitas
     */
    public function obtenerVisitas()
    {
        try {
            $visitas = VisitaCampo::with(['detalleRuta.cuenta.deudor', 'resultado', 'evidencias'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'data'   => $visitas
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error al obtener el historial de visitas.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar observaciones o resultado de una visita de campo
     */
    public function actualizarVisita(Request $request, $id)
    {
        try {
            // Buscar por el identificador de la visita
            $visita = VisitaCampo::find($id);

            if (!$visita) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Visita no encontrada.'
                ], 404);
            }

            // Actualizar Observaciones si fueron enviadas
            if ($request->has('observaciones')) {
                $visita->Observaciones = $request->observaciones;
            }

            // Actualizar resultado si es numérico (ID_Estatus)
            if ($request->has('resultado') && is_numeric($request->resultado)) {
                $visita->ID_Resultado = $request->resultado;
            }

            $visita->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Visita actualizada correctamente.',
                'data'    => $visita
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Error al actualizar la visita.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}

   