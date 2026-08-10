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
        <h1 class="text-2xl font-bold text-white">Promesas de Pago</h1>
        <p class="text-gray-400 text-sm mt-1">Control y seguimiento de acuerdos de pago establecidos.</p>
    </div>

    <!-- Barra de Búsqueda -->
    <div class="bg-gray-900 rounded-lg shadow-lg p-4 mb-6 border border-gray-800">
        <form method="GET" action="{{ route('abogado.promesas') }}" class="flex gap-4 items-end w-full md:w-1/2">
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
                <a href="{{ route('abogado.promesas') }}" class="px-4 py-2.5 bg-gray-700 hover:bg-gray-600 text-white font-bold text-sm rounded transition-colors">
                    Limpiar
                </a>
            </div>
        </form>
    </div>

    <!-- Tabla de Promesas de Pago -->
    <div class="bg-gray-900 rounded-lg shadow-lg overflow-hidden border border-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm text-gray-300">
                <thead class="bg-gray-950 uppercase text-gray-500 font-semibold text-xs border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4">Cuenta / Deudor</th>
                        <th class="px-6 py-4">Usuario Gestor</th>
                        <th class="px-6 py-4">Monto Acordado</th>
                        <th class="px-6 py-4 text-center">Fecha Límite</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($promesas as $promesa)
                        <tr class="hover:bg-gray-800/50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $promesa->Nombre_completo }}</div>
                                <div class="text-xs text-gray-500">Cuenta: {{ $promesa->ID_Cuenta }} | Banco: {{ $promesa->banco }}</div>
                            </td>
                            
                            <td class="px-6 py-4 font-bold text-gray-400">
                                {{ $promesa->usuario_gestor ?? 'No registrado' }}
                            </td>
                            
                            <td class="px-6 py-4 text-blue-400 font-bold text-base">
                                ${{ number_format($promesa->Monto_Acordado, 2) }}
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                @php
                                    $fechaLimite = \Carbon\Carbon::parse($promesa->Fecha_Limite)->startOfDay();
                                    $hoy = \Carbon\Carbon::now()->startOfDay();
                                    $diasDiferencia = $hoy->diffInDays($fechaLimite, false);
                                @endphp
                                
                                <div class="font-bold text-white mb-1">
                                    {{ $fechaLimite->format('d/m/Y') }}
                                </div>
                                
                                @if($diasDiferencia > 0)
                                    <span class="px-2 py-1 bg-blue-900/30 text-blue-400 text-xs rounded border border-blue-800/50">
                                        Faltan {{ $diasDiferencia }} día(s)
                                    </span>
                                @elseif($diasDiferencia == 0)
                                    <span class="px-2 py-1 bg-yellow-900/30 text-yellow-400 text-xs rounded border border-yellow-800/50 font-bold">
                                        Vence Hoy
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-red-900/30 text-red-400 text-xs rounded border border-red-800/50 font-bold">
                                        Vencida hace {{ abs($diasDiferencia) }} día(s)
                                    </span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <button type="button" 
                                    class="btn-ver-promesa inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded transition-colors"
                                    data-promesa="{{ json_encode($promesa) }}">
                                    Ver
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-12 h-12 mb-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    <p>No se encontraron promesas de pago activas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Overlay -->
<div id="modal-ver-promesa" class="fixed inset-0 z-50 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
    <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-5xl my-auto">
        
        <!-- Header del Modal -->
        <div class="flex justify-between items-center border-b border-gray-700 p-4">
            <h2 class="text-xl font-bold text-white">Detalles de la Promesa de Pago</h2>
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

            <!-- Sección de Información de la Promesa -->
            <div class="mt-6 bg-gray-950 p-4 rounded-lg border border-gray-800">
                <h3 class="text-lg font-semibold text-green-400 mb-4 border-b border-gray-700 pb-2">Acuerdo Registrado</h3>
                
                <div class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Capturado por:</label>
                            <input type="text" id="m-gestor" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Monto Acordado:</label>
                            <input type="text" id="m-monto-acordado" readonly class="w-full bg-gray-800 border border-blue-600 text-blue-400 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-gray-400 font-bold mb-2">Fecha Límite:</label>
                            <input type="text" id="m-fecha-limite" readonly class="w-full bg-gray-800 border border-gray-600 text-gray-300 font-bold text-sm rounded block p-2.5 cursor-not-allowed">
                        </div>
                    </div>

                    <!-- Comentario del acuerdo LIMPIO -->
                    <div class="w-full">
                        <label class="block text-gray-400 font-bold mb-2">Comentarios de la gestión:</label>
                        <textarea id="m-comentarios" readonly rows="2" class="w-full bg-gray-800 border border-gray-600 text-gray-300 text-sm rounded block p-2.5 resize-none cursor-not-allowed"></textarea>
                    </div>

                    <!-- Documento Guardado (Sin texto de quita base) -->
                    <div class="w-full mt-2 bg-gray-900 p-4 rounded-lg border border-gray-700">
                        <div class="flex justify-between items-center">
                            <h4 class="text-blue-400 font-bold">Documento / Carta Convenio</h4>
                            <div id="div-doc-asignado">
                                <a id="link-descarga-doc" href="#" target="_blank" class="hidden inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded transition-colors text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Descargar Archivo
                                </a>
                                <p id="no-doc-text" class="text-gray-500 italic text-sm">No se adjuntó documento.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones de Decisión (Pagada vs Rota) -->
                    <div class="w-full mt-4 flex flex-col md:flex-row gap-4">
                        <!-- Pagar Promesa -->
                        <div class="flex-1 bg-green-900/20 p-4 rounded-lg border border-green-800 text-center">
                            <h4 class="text-green-400 font-bold mb-2">¿Se recibió el pago?</h4>
                            <p class="text-gray-400 text-xs mb-4">La cuenta pasará a "Cuenta Pagada" y su saldo será cero.</p>
                            <form id="form-pagar-promesa" method="POST" action="">
                                @csrf
                                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded transition-colors" onclick="return confirm('¿Estás seguro de marcar esta cuenta como pagada? Esta acción no se puede deshacer.');">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Sí, marcar como Pagada
                                </button>
                            </form>
                        </div>
                        <!-- Incumplir Promesa -->
                        <div class="flex-1 bg-red-900/20 p-4 rounded-lg border border-red-800 text-center">
                            <h4 class="text-red-400 font-bold mb-2">¿Se incumplió la promesa?</h4>
                            <p class="text-gray-400 text-xs mb-4">El estatus cambiará a "Promesa Rota" para futura gestión.</p>
                            <form id="form-incumplir-promesa" method="POST" action="">
                                @csrf
                                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded transition-colors" onclick="return confirm('¿Estás seguro de reportar esta promesa como incumplida? La cuenta regresará a la cartera.');">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    No, se incumplió la promesa
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal-ver-promesa');
    const btnCerrar = document.getElementById('btn-cerrar-modal');
    const formPagar = document.getElementById('form-pagar-promesa');
    const formIncumplir = document.getElementById('form-incumplir-promesa');
    const formatterVisual = new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    document.querySelectorAll('.btn-ver-promesa').forEach(button => {
        button.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-promesa'));

            // 1. Poblado de Datos del Cliente
            document.getElementById('m-nombre').textContent = data.Nombre_completo || 'N/A';
            document.getElementById('m-rfc-curp').textContent = (data.RFC_CURP || 'N/A');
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

            // 3. Poblado de Datos de la Promesa y Limpieza del Comentario
            document.getElementById('m-gestor').value = data.usuario_gestor || 'No registrado';
            document.getElementById('m-monto-acordado').value = '$' + formatterVisual.format(data.Monto_Acordado);
            
            // Limpieza del prefijo generado por la carga de documentos
            let comentarioOriginal = data.ultimo_comentario || 'Sin comentarios registrados.';
            let comentarioLimpio = comentarioOriginal.replace(/\[DOC ADJUNTO:.*?\]\s*/g, '');
            document.getElementById('m-comentarios').value = comentarioLimpio;
            
            // Formatear Fecha
            const fechaParts = data.Fecha_Limite.split('-');
            document.getElementById('m-fecha-limite').value = `${fechaParts[2]}/${fechaParts[1]}/${fechaParts[0]}`;

            // 4. Lógica del Enlace de Descarga
            const linkDescarga = document.getElementById('link-descarga-doc');
            const noDocText = document.getElementById('no-doc-text');

            if (data.documento) {
                linkDescarga.href = '/storage/' + data.documento;
                linkDescarga.classList.remove('hidden');
                noDocText.classList.add('hidden');
            } else {
                linkDescarga.classList.add('hidden');
                noDocText.classList.remove('hidden');
            }
            
            // 5. Configurar los Formularios de Acción
            formPagar.action = `/abogado/promesas-pago/${data.ID_Cuenta}/pagar`;
            formIncumplir.action = `/abogado/promesas-pago/${data.ID_Cuenta}/incumplir`;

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