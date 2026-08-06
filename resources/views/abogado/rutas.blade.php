@extends('abogado') 

@section('content')
<div class="p-6 relative">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Rutas de Campo</h1>
        <p class="text-gray-400 text-sm mt-1">Cuentas activas en gestión domiciliaria y máxima presión.</p>
    </div>

    <!-- Barra de Búsqueda -->
    <div class="bg-gray-900 rounded-lg shadow-lg p-4 mb-6 border border-gray-800">
        <form method="GET" action="{{ route('abogado.rutas') }}" class="flex gap-4 items-end w-full md:w-1/2">
            <div class="flex-grow">
                <label for="nombre" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" value="{{ request('nombre') }}" placeholder="Buscar por nombre..." 
                    class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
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
                                <span class="px-2 py-1 bg-yellow-900/30 text-yellow-400 text-xs rounded-full border border-yellow-800/50">
                                    {{ $ruta->estado }}
                                </span>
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
                <!-- Columna: Info Deudor -->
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

                <!-- Columna: Info Cuenta -->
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
                        <!-- Gestor Asignado -->
                        <div class="w-full md:w-1/2">
                            <label class="block text-gray-400 font-bold mb-2">Gestor de Cobranza Asignado:</label>
                            <input type="text" id="m-gestor" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>

                        <!-- Quita Seleccionada -->
                        <div class="w-full md:w-1/2">
                            <label class="block text-gray-400 font-bold mb-2">Quita / Plan a Ofrecer:</label>
                            <input type="text" id="m-quita-seleccionada" readonly class="w-full bg-gray-800 border border-gray-600 text-green-400 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>
                    </div>

                    <!-- Documento Guardado -->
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

                    <!-- Comentarios de la Asignación -->
                    <div class="w-full mt-2">
                        <label class="block text-gray-400 font-bold mb-2">Comentarios / Notas para la visita:</label>
                        <textarea id="m-comentarios" rows="3" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 text-sm rounded block p-2.5 resize-none cursor-not-allowed"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal-ver-ruta');
    const btnCerrar = document.getElementById('btn-cerrar-modal');
    const formatterVisual = new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    document.querySelectorAll('.btn-ver-ruta').forEach(button => {
        button.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-ruta'));

            // 1. Poblado de Datos del Cliente
            document.getElementById('m-nombre').textContent = data.nombre_completo || 'N/A';
            document.getElementById('m-rfc-curp').textContent = (data.RFC_CURP || '') + ' / ' + (data.CURP || 'N/A');
            document.getElementById('m-telefono').textContent = data.Telefono_Principal || 'N/A';
            document.getElementById('m-correo').textContent = data.Correo || 'N/A';
            document.getElementById('m-calle').textContent = data.Calle_Numero || 'N/A';
            document.getElementById('m-colonia').textContent = data.Colonia || 'N/A';
            document.getElementById('m-cp').textContent = data.CP || 'N/A';
            
            // 2. Poblado de Detalles de la Deuda
            document.getElementById('m-banco').textContent = data.banco || 'N/A';
            document.getElementById('m-dias').textContent = data.Dias_Mora || '0';
            document.getElementById('m-tarjeta').textContent = data.Numero_Tarjeta || 'N/A';
            document.getElementById('m-tipo-tarjeta').textContent = data.Tipo_Tarjeta || 'N/A';
            document.getElementById('m-deuda-total').textContent = formatterVisual.format(data.deuda_total || 0);
            document.getElementById('m-quita-maxima').textContent = formatterVisual.format(data.quita_maxima || 0);
            document.getElementById('m-quita-minima').textContent = formatterVisual.format(data.quita_minima || 0);

            // 3. Poblado de Datos de Asignación (Solo lectura)
            document.getElementById('m-gestor').value = data.gestor_campo || 'Sin asignar';
            document.getElementById('m-comentarios').value = data.ruta_comentarios || 'Sin comentarios u observaciones registradas.';
            
            if (data.quita_monto > 0) {
                 document.getElementById('m-quita-seleccionada').value = '$' + formatterVisual.format(data.quita_monto);
            } else {
                 document.getElementById('m-quita-seleccionada').value = 'Plan Especial / Sin descuento directo';
            }

            // 4. Lógica del Enlace de Descarga
            const linkDescarga = document.getElementById('link-descarga-doc');
            const noDocText = document.getElementById('no-doc-text');
            const docName = document.getElementById('doc-name');

            if (data.ruta_documento) {
                linkDescarga.href = '/storage/' + data.ruta_documento;
                linkDescarga.classList.remove('hidden');
                noDocText.classList.add('hidden');
                // Extraer solo el nombre del archivo de la ruta (ej. 'documentos_quitas/archivo.pdf' -> 'archivo.pdf')
                docName.textContent = data.ruta_documento.split('/').pop();
            } else {
                linkDescarga.classList.add('hidden');
                noDocText.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
        });
    });

    // Cerrar Modal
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