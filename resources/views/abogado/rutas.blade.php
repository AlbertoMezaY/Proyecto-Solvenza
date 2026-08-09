@extends('abogado') 

@section('content')
<div class="p-6 relative">
    
    @if(session('success'))
        <div id="alerta-exito" class="mb-4 p-4 bg-green-900/50 border border-green-500 text-green-300 rounded transition-opacity duration-1000">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div id="alerta-error" class="mb-4 p-4 bg-red-900/50 border border-red-500 text-red-300 rounded transition-opacity duration-1000">
            {{ session('error') }}
        </div>
    @endif

    <!-- Script para ocultar las alertas a los 5 segundos -->
    <script>
        setTimeout(function() {
            let alertas = ['alerta-exito', 'alerta-error'];
            
            alertas.forEach(function(id) {
                let alerta = document.getElementById(id);
                if (alerta) {
                    // Vuelve transparente el div suavemente
                    alerta.style.opacity = '0';
                    // Espera 1 segundo a que termine la animación y lo desaparece
                    setTimeout(function() {
                        alerta.style.display = 'none';
                    }, 1000);
                }
            });
        }, 5000);
    </script>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Rutas de Campo</h1>
        <p class="text-gray-400 text-sm mt-1">Cuentas activas en gestión domiciliaria y máxima presión.</p>
    </div>

    <!-- Barra de Búsqueda y Filtros -->
    <div class="bg-gray-900 rounded-lg shadow-lg p-4 mb-6 border border-gray-800">
        <form method="GET" action="{{ route('abogado.rutas') }}" class="flex flex-wrap md:flex-nowrap gap-4 items-end w-full">
            <div class="flex-grow">
                <label for="nombre" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" value="{{ request('nombre') }}" placeholder="Buscar por nombre..." 
                    class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
            </div>
            
            <div class="w-full md:w-56">
                <label for="estatus" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Estatus Actual</label>
                <select name="estatus" id="estatus" class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                    <option value="Todos">Todos</option>
                    @foreach($catalogoEstatusRutas as $est)
                        <option value="{{ $est->ID_Estatus }}" {{ request('estatus') == $est->ID_Estatus ? 'selected' : '' }}>{{ $est->Nombre_Estatus }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Buscar
                </button>
                <a href="{{ route('abogado.rutas') }}" class="px-4 py-2.5 bg-gray-700 hover:bg-gray-600 text-white font-bold text-sm rounded transition-colors">
                    Limpiar
                </a>
            </div>
        </form>
    </div>

    <!-- Tabla de Rutas -->
    <div class="bg-gray-900 rounded-lg shadow-lg overflow-hidden border border-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm text-gray-300">
                <thead class="bg-gray-950 uppercase text-gray-500 font-semibold text-xs border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4">Cuenta / Nombre</th>
                        <th class="px-6 py-4">Gestor de Campo</th>
                        <th class="px-6 py-4">Estatus Actual</th>
                        <th class="px-6 py-4">Deuda Total</th>
                        <th class="px-6 py-4">Comentarios de Asignación</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($rutas as $ruta)
                        <tr class="hover:bg-gray-800/50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $ruta->nombre_completo }}</div>
                                <div class="text-xs text-gray-500">ID Cuenta: {{ $ruta->ID_Cuenta }} | Banco: {{ $ruta->banco }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-blue-400">
                                {{ $ruta->gestor_campo ?? 'Sin asignar' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 bg-yellow-900/30 text-yellow-400 text-xs rounded-full border border-yellow-800/50">
                                        {{ $ruta->estado }}
                                    </span>
                                    
                                    @if($ruta->contador_visitas > 0)
                                        <span class="inline-flex items-center justify-center w-5 h-5 bg-red-900/50 text-red-300 text-xs font-bold rounded-full border border-red-700" title="Ha estado en ruta {{ $ruta->contador_visitas }} vez/veces">
                                            {{ $ruta->contador_visitas }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-red-400 font-semibold">
                                ${{ number_format($ruta->deuda_total, 2) }}
                            </td>
                            <td class="px-6 py-4 text-gray-400 truncate max-w-xs" title="{{ $ruta->ruta_comentarios }}">
                                {{ $ruta->ruta_comentarios ?? 'Sin comentarios' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button type="button" 
                                    class="btn-ver-ruta inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded transition-colors"
                                    data-ruta="{{ json_encode($ruta) }}">
                                    Ver
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-12 h-12 mb-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    <p>No hay cuentas activas en rutas de campo.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Overlay (Vista de Asignación) -->
<div id="modal-ver-ruta" class="fixed inset-0 z-50 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
    <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-5xl my-auto">
        
        <!-- Header del Modal -->
        <div class="flex justify-between items-center border-b border-gray-700 p-4">
            <h2 class="text-xl font-bold text-white">Detalles de la Ruta Asignada</h2>
            <button type="button" id="btn-cerrar-modal" class="text-gray-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Cuerpo del Modal -->
        <div class="p-6 text-sm text-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                    <h3 class="text-lg font-semibold text-blue-400 mb-4 border-b border-gray-700 pb-2">Datos del Cliente</h3>
                    <ul class="space-y-2">
                        <li><span class="font-bold text-gray-500">Nombre:</span> <span id="m-nombre"></span></li>
                        <li><span class="font-bold text-gray-500">RFC/CURP:</span> <span id="m-rfc-curp"></span></li>
                        <li><span class="font-bold text-gray-500">Teléfono:</span> <span id="m-telefono"></span></li>
                        <li><span class="font-bold text-gray-500">Correo:</span> <span id="m-correo"></span></li>
                        <li><span class="font-bold text-gray-500">Calle/Núm:</span> <span id="m-calle"></span></li>
                        <li><span class="font-bold text-gray-500">Colonia:</span> <span id="m-colonia"></span></li>
                        <li><span class="font-bold text-gray-500">Código Postal:</span> <span id="m-cp"></span></li>
                    </ul>
                </div>

                <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                    <h3 class="text-lg font-semibold text-red-400 mb-4 border-b border-gray-700 pb-2">Detalles de la Deuda</h3>
                    <ul class="space-y-2">
                        <li><span class="font-bold text-gray-500">Banco Origen:</span> <span id="m-banco"></span></li>
                        <li><span class="font-bold text-gray-500">Días de Mora:</span> <span id="m-dias"></span></li>
                        <li><span class="font-bold text-gray-500">Núm. Tarjeta:</span> <span id="m-tarjeta"></span></li>
                        <li><span class="font-bold text-gray-500">Tipo Tarjeta:</span> <span id="m-tipo-tarjeta"></span></li>
                        
                        <li class="border-t border-gray-700 mt-2 pt-2"><span class="font-bold text-gray-500">Deuda Total Calculada:</span> <span class="text-red-400 font-bold">$<span id="m-deuda-total"></span></span></li>
                        <li><span class="font-bold text-gray-500">Quita Máxima:</span> <span class="text-green-400 font-bold">$<span id="m-quita-maxima"></span></span></li>
                        <li><span class="font-bold text-gray-500">Quita Mínima:</span> <span class="text-green-400 font-bold">$<span id="m-quita-minima"></span></span></li>
                    </ul>
                </div>
            </div>

            <!-- Sección de Información de la Asignación -->
            <div class="mt-6 bg-gray-950 p-4 rounded-lg border border-gray-800">
                <h3 class="text-lg font-semibold text-green-400 mb-4 border-b border-gray-700 pb-2">Instrucciones para el Gestor</h3>
                
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col md:flex-row items-start gap-4">
                        <div class="w-full md:w-1/2">
                            <label class="block text-gray-400 font-bold mb-2">Gestor de Cobranza Asignado:</label>
                            <input type="text" id="m-gestor" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>

                        <div class="w-full md:w-1/2">
                            <label class="block text-gray-400 font-bold mb-2">Quita / Plan a Ofrecer:</label>
                            <input type="text" id="m-quita-seleccionada" readonly class="w-full bg-gray-800 border border-gray-600 text-green-400 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="w-full mt-2 bg-gray-900 p-4 rounded-lg border border-gray-700">
                        <h4 class="text-blue-400 font-bold mb-3 border-b border-gray-700 pb-1">Documento Entregado al Gestor</h4>
                        <div id="div-doc-asignado">
                            <a id="link-descarga-doc" href="#" target="_blank" class="hidden inline-flex items-center gap-2 mt-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded transition-colors text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Descargar: <span id="doc-name" class="font-normal italic"></span>
                            </a>
                            <p id="no-doc-text" class="text-gray-500 italic mt-2">No se adjuntó ningún documento físico para esta visita.</p>
                        </div>
                    </div>

                    <div class="w-full mt-2">
                        <label class="block text-gray-400 font-bold mb-2">Comentarios / Notas para la visita:</label>
                        <textarea id="m-comentarios" rows="3" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 text-sm rounded block p-2.5 resize-none cursor-not-allowed"></textarea>
                    </div>
                </div>
            </div>

            <!-- Sección: Resultados de la Última Visita en Campo -->
            <div id="seccion-resultados-visita" class="mt-6 bg-gray-950 p-4 rounded-lg border border-gray-800 hidden">
                <h3 class="text-lg font-semibold text-yellow-400 mb-4 border-b border-gray-700 pb-2 flex justify-between items-center">
                    <span>Resultados de la Última Visita en Campo</span>
                    <span id="v-fecha" class="text-sm text-gray-400 font-normal"></span>
                </h3>
                
                <div class="flex flex-col gap-4">
                    <div class="w-full">
                        <label class="block text-gray-400 font-bold mb-2">Observaciones del Gestor:</label>
                        <textarea id="v-observaciones" rows="3" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 text-sm rounded block p-2.5 resize-none cursor-not-allowed"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                        <!-- Sección Acuse PDF / Firma -->
                        <div class="bg-gray-900 p-3 rounded-lg border border-gray-700 flex flex-col items-center justify-start">
                            <span class="text-blue-400 font-bold mb-2 text-xs uppercase text-center block w-full">Acuse de Visita / Firma</span>
                            <div id="v-container-firma" class="w-full flex justify-center items-center flex-grow min-h-[128px]"></div>
                        </div>
                        
                        <!-- Sección Evidencias Fotográficas -->
                        <div class="bg-gray-900 p-3 rounded-lg border border-gray-700 md:col-span-2">
                            <span class="text-blue-400 font-bold mb-2 text-xs uppercase block text-center w-full">Evidencias Fotográficas</span>
                            <div id="v-container-fotos" class="grid grid-cols-2 gap-4 justify-center items-start"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción (Reasignar a Ruta o Asignar a Legal) -->
            <div id="div-btn-acciones" class="mt-6 flex justify-end gap-4 hidden">
                <button type="button" id="btn-mostrar-legal" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    Asignar a Legal
                </button>
                <button type="button" id="btn-mostrar-reasignacion" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reasignar a Ruta
                </button>
            </div>

            <!-- Formulario de Reasignación a Ruta (Oculto) -->
            <div id="seccion-reasignacion" class="mt-6 bg-gray-900 p-6 rounded-lg border border-blue-800 shadow-inner hidden">
                <h3 class="text-lg font-semibold text-blue-400 mb-4 border-b border-gray-700 pb-2">Configurar Nueva Asignación de Ruta</h3>
                
                <form id="form-reasignar" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Seleccionar Gestor: <span class="text-red-500">*</span></label>
                            <select name="id_gestor" required class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                <option value="">Seleccione un gestor...</option>
                                @foreach($gestores as $gestor)
                                    <option value="{{ $gestor->ID_Usuario }}">{{ $gestor->Nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Fecha de la Ruta: <span class="text-red-500">*</span></label>
                            <input type="date" name="fecha_asignacion" required class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                        </div>

                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Seleccionar Quita / Plan (Opcional):</label>
                            <select id="select-monto-reasignar" name="monto_quita" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                <option value="">Conservar oferta anterior</option>
                                <option value="" id="opt-maxima-reasignar">Quita Máxima</option>
                                <option value="" id="opt-minima-reasignar">Quita Mínima</option>
                                <option value="manual">Otro monto (Manual)</option>
                            </select>
                        </div>

                        <div id="div-monto-manual" class="hidden">
                            <label class="block text-gray-400 font-bold mb-2">Monto Manual ($): <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" id="monto_manual" name="monto_manual" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                        </div>

                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Cargar Nueva Carta / Documento (Opcional):</label>
                            <input type="file" name="documento_ruta" accept=".pdf,.doc,.docx" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-gray-400 font-bold mb-2">Comentarios Adicionales (Opcional):</label>
                            <textarea name="comentarios" rows="2" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5 resize-none" placeholder="Instrucciones adicionales para el gestor..."></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6 text-right flex justify-end gap-2">
                        <button type="button" id="btn-cancelar-reasignacion" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded transition-colors">
                            Guardar Reasignación
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulario Asignar a Legal (Oculto) -->
            <div id="seccion-legal" class="mt-6 bg-gray-900 p-6 rounded-lg border border-purple-800 shadow-inner hidden">
                <h3 class="text-lg font-semibold text-purple-400 mb-4 border-b border-gray-700 pb-2">Asignar a Despacho Legal</h3>
                <form id="form-legal" method="POST" action="">
                    @csrf
                    @method('POST')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-gray-400 font-bold mb-2">Nombre del Despacho: <span class="text-red-500">*</span></label>
                            <input type="text" name="despacho" required class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-purple-500 focus:border-purple-500 block p-2.5" placeholder="Ej. Despacho Valeriano">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-400 font-bold mb-2">Comentarios de Asignación: <span class="text-red-500">*</span></label>
                            <textarea name="comentarios" required rows="3" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-purple-500 focus:border-purple-500 block p-2.5 resize-none" placeholder="Motivo de la asignación legal o instrucciones para el despacho..."></textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right flex justify-end gap-2">
                        <button type="button" id="btn-cancelar-legal" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded transition-colors">
                            Confirmar Asignación Legal
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal-ver-ruta');
    const btnCerrar = document.getElementById('btn-cerrar-modal');
    
    const btnAccionesContainer = document.getElementById('div-btn-acciones');
    const btnMostrarReasignacion = document.getElementById('btn-mostrar-reasignacion');
    const seccionReasignacion = document.getElementById('seccion-reasignacion');
    const btnCancelarReasignacion = document.getElementById('btn-cancelar-reasignacion');
    const formReasignar = document.getElementById('form-reasignar');
    
    const btnMostrarLegal = document.getElementById('btn-mostrar-legal');
    const seccionLegal = document.getElementById('seccion-legal');
    const btnCancelarLegal = document.getElementById('btn-cancelar-legal');
    const formLegal = document.getElementById('form-legal');

    const selectMontoReasignar = document.getElementById('select-monto-reasignar');
    const divMontoManual = document.getElementById('div-monto-manual');
    const inputMontoManual = document.getElementById('monto_manual');
    const optMaximaReasignar = document.getElementById('opt-maxima-reasignar');
    const optMinimaReasignar = document.getElementById('opt-minima-reasignar');

    const formatterVisual = new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function formatAssetUrl(path) {
    if (!path) return '';
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    
    // Remueve barras iniciales sobrantes o duplicadas
    let cleanPath = path.replace(/^\/+/, '');
    
    // Si la ruta aún no empieza con 'storage/', se le agrega
    if (!cleanPath.startsWith('storage/')) {
        cleanPath = 'storage/' + cleanPath;
    }
    
    return '/' + cleanPath;
}

    selectMontoReasignar.addEventListener('change', function() {
        if (this.value === 'manual') {
            divMontoManual.classList.remove('hidden');
            inputMontoManual.setAttribute('required', 'required');
        } else {
            divMontoManual.classList.add('hidden');
            inputMontoManual.removeAttribute('required');
            inputMontoManual.value = '';
        }
    });

    document.querySelectorAll('.btn-ver-ruta').forEach(button => {
        button.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-ruta'));

            seccionReasignacion.classList.add('hidden');
            seccionLegal.classList.add('hidden');
            btnAccionesContainer.classList.add('hidden');
            selectMontoReasignar.value = '';
            divMontoManual.classList.add('hidden');
            inputMontoManual.removeAttribute('required');

            optMaximaReasignar.value = data.quita_maxima || 0;
            optMaximaReasignar.textContent = 'Quita Máxima ($' + formatterVisual.format(data.quita_maxima || 0) + ')';
            optMinimaReasignar.value = data.quita_minima || 0;
            optMinimaReasignar.textContent = 'Quita Mínima ($' + formatterVisual.format(data.quita_minima || 0) + ')';

            document.getElementById('m-nombre').textContent = data.nombre_completo || 'N/A';
            document.getElementById('m-rfc-curp').textContent = (data.RFC_CURP || '') + ' / ' + (data.CURP || 'N/A');
            document.getElementById('m-telefono').textContent = data.Telefono_Principal || 'N/A';
            document.getElementById('m-correo').textContent = data.Correo || 'N/A';
            document.getElementById('m-calle').textContent = data.Calle_Numero || 'N/A';
            document.getElementById('m-colonia').textContent = data.Colonia || 'N/A';
            document.getElementById('m-cp').textContent = data.CP || 'N/A';
            
            document.getElementById('m-banco').textContent = data.banco || 'N/A';
            document.getElementById('m-dias').textContent = data.Dias_Mora || '0';
            document.getElementById('m-tarjeta').textContent = data.Numero_Tarjeta || 'N/A';
            document.getElementById('m-tipo-tarjeta').textContent = data.Tipo_Tarjeta || 'N/A';
            document.getElementById('m-deuda-total').textContent = formatterVisual.format(data.deuda_total || 0);
            document.getElementById('m-quita-maxima').textContent = formatterVisual.format(data.quita_maxima || 0);
            document.getElementById('m-quita-minima').textContent = formatterVisual.format(data.quita_minima || 0);

            document.getElementById('m-gestor').value = data.gestor_campo || 'Sin asignar';
            document.getElementById('m-comentarios').value = data.ruta_comentarios || 'Sin comentarios u observaciones registradas.';
            
            if (data.quita_monto > 0) {
                 document.getElementById('m-quita-seleccionada').value = '$' + formatterVisual.format(data.quita_monto);
            } else {
                 document.getElementById('m-quita-seleccionada').value = 'Plan Especial / Sin descuento directo';
            }

            // Descarga de Carta/Convenio asignada
            const linkDescarga = document.getElementById('link-descarga-doc');
            const noDocText = document.getElementById('no-doc-text');
            const docName = document.getElementById('doc-name');

            if (data.ruta_documento) {
                linkDescarga.href = formatAssetUrl(data.ruta_documento);
                linkDescarga.classList.remove('hidden');
                noDocText.classList.add('hidden');
                docName.textContent = 'Carta / Convenio';
            } else {
                linkDescarga.classList.add('hidden');
                noDocText.classList.remove('hidden');
            }

            // Resultados Visita
            const sectionVisita = document.getElementById('seccion-resultados-visita');
            if (data.visita_observaciones || data.visita_firma || data.visita_fotos) {
                sectionVisita.classList.remove('hidden');
                document.getElementById('v-observaciones').value = data.visita_observaciones || 'Sin observaciones registradas.';
                
                if (data.visita_fecha) {
                    const d = new Date(data.visita_fecha);
                    const opciones = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
                    document.getElementById('v-fecha').textContent = d.toLocaleDateString('es-MX', opciones);
                } else {
                    document.getElementById('v-fecha').textContent = '';
                }

                // Renderizado condicional de Acuse PDF o Imagen de Firma
                const containerFirma = document.getElementById('v-container-firma');
                if (data.visita_firma) {
                    const docUrl = formatAssetUrl(data.visita_firma);
                    const esPdf = docUrl.toLowerCase().endsWith('.pdf') || docUrl.includes('/acuses/');

                    if (esPdf) {
                        // Tarjeta interactiva para consultar o descargar el Acuse PDF
                        containerFirma.innerHTML = `
                            <div class="w-full flex flex-col items-center justify-center p-3 bg-gray-800 rounded border border-gray-700 text-center">
                                <svg class="w-10 h-10 text-red-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-xs text-gray-300 font-semibold mb-2 block">Acuse PDF Registrado</span>
                                <a href="${docUrl}" target="_blank" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded transition-colors inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Ver Acuse
                                </a>
                            </div>`;
                    } else {
                        // Muestra la imagen de la firma si fuera un trazado o imagen PNG
                        containerFirma.innerHTML = `
                            <div class="w-full h-32 bg-gray-800 flex items-center justify-center rounded border border-gray-600 overflow-hidden">
                                <a href="${docUrl}" target="_blank" title="Ver firma en tamaño completo" class="w-full h-full flex items-center justify-center">
                                    <img src="${docUrl}" alt="Firma" class="w-full h-full object-contain p-2 hover:scale-105 transition-transform" onerror="this.onerror=null; this.parentElement.outerHTML='<span class=\\'text-gray-500 text-xs text-center px-2\\'>No se pudo cargar la imagen</span>';">
                                </a>
                            </div>`;
                    }
                } else {
                    containerFirma.innerHTML = '<div class="w-full h-32 flex items-center justify-center"><p class="text-gray-500 italic text-xs text-center">Sin acuse o firma registrada</p></div>';
                }

                // Renderizado de Fotografías de Evidencia (Actualizado)
                const containerFotos = document.getElementById('v-container-fotos');
                containerFotos.innerHTML = '';

                if (data.visita_fotos) {
                    let listaFotos = [];

                    // 1. Si viene como un Array o JSON directo de Laravel
                    if (Array.isArray(data.visita_fotos)) {
                        listaFotos = data.visita_fotos;
                    } else if (typeof data.visita_fotos === 'string') {
                        // 2. Si viene serializado en string (JSON string, @@@, o ruta simple)
                        if (data.visita_fotos.trim().startsWith('[')) {
                            try { listaFotos = JSON.parse(data.visita_fotos); } catch(e) {}
                        } else if (data.visita_fotos.includes('@@@')) {
                            listaFotos = data.visita_fotos.split('@@@');
                        } else {
                            listaFotos = [data.visita_fotos];
                        }
                    }

                    if (listaFotos.length > 0) {
                        listaFotos.forEach(item => {
                            let tipo = 'Evidencia';
                            let rutaRaw = '';

                            if (typeof item === 'object' && item !== null) {
                                // Soporte para clave URL_Foto de DB o url/ruta
                                rutaRaw = item.URL_Foto || item.url || item.ruta || '';
                                tipo = item.Tipo_Evidencia || item.tipo || 'Evidencia';
                            } else if (typeof item === 'string') {
                                let fotoStr = item.trim();
                                if (!fotoStr) return;

                                if (fotoStr.includes('|||')) {
                                    const partes = fotoStr.split('|||');
                                    tipo = partes[0].trim() || 'Evidencia';
                                    rutaRaw = partes[1].trim();
                                } else {
                                    rutaRaw = fotoStr;
                                }
                            }

                            if (!rutaRaw) return;

                            const fotoUrl = formatAssetUrl(rutaRaw);

                            containerFotos.innerHTML += `
                                <div class="text-center flex flex-col items-center justify-between w-full">
                                    <a href="${fotoUrl}" target="_blank" title="Ampliar ${tipo}" class="w-full h-32 bg-gray-800 flex items-center justify-center rounded border border-gray-600 mb-2 overflow-hidden group">
                                        <img src="${fotoUrl}" alt="${tipo}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" 
                                             onerror="console.error('Error cargando imagen en URL:', '${fotoUrl}'); this.onerror=null; this.parentElement.outerHTML='<div class=\\'w-full h-32 bg-gray-800 flex items-center justify-center rounded border border-gray-600 mb-2\\'><span class=\\'text-gray-500 text-xs text-center px-2\\'>Imagen no encontrada</span></div>';">
                                    </a>
                                    <span class="text-gray-400 text-xs font-semibold px-2 py-1 bg-gray-800 rounded w-full truncate" title="${tipo}">${tipo}</span>
                                </div>
                            `;
                        });
                    } else {
                        containerFotos.innerHTML = '<div class="col-span-2 w-full h-32 flex items-center justify-center"><p class="text-gray-500 italic text-xs text-center">Sin fotografías capturadas</p></div>';
                    }
                } else {
                    containerFotos.innerHTML = '<div class="col-span-2 w-full h-32 flex items-center justify-center"><p class="text-gray-500 italic text-xs text-center">Sin fotografías capturadas</p></div>';
                }

            } else {
                sectionVisita.classList.add('hidden');
            }

            if (data.estado === 'Carta Entregada' || data.estado === 'No Localizado') {
                btnAccionesContainer.classList.remove('hidden');
                formReasignar.action = `/abogado/rutas/reasignar/${data.ID_Cuenta}`;
                formLegal.action = `/abogado/rutas/legal/${data.ID_Cuenta}`;
            }

            modal.classList.remove('hidden');
        });
    });

    btnMostrarReasignacion.addEventListener('click', function() {
        seccionReasignacion.classList.remove('hidden');
        btnAccionesContainer.classList.add('hidden');
    });

    btnCancelarReasignacion.addEventListener('click', function() {
        seccionReasignacion.classList.add('hidden');
        btnAccionesContainer.classList.remove('hidden');
    });

    btnMostrarLegal.addEventListener('click', function() {
        seccionLegal.classList.remove('hidden');
        btnAccionesContainer.classList.add('hidden');
    });

    btnCancelarLegal.addEventListener('click', function() {
        seccionLegal.classList.add('hidden');
        btnAccionesContainer.classList.remove('hidden');
    });

    btnCerrar.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});
</script>
@endsection