<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Promesas de Pago (Admin)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex relative pb-24">

    <!-- BARRA LATERAL -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex fixed h-full z-10">
        <div>
           <div class="p-6 border-b border-gray-800 flex items-center gap-3">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Solvenza" style="width: 50px; height: auto;">
                <div>
                    <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
                </div>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>📊</span> <span>Inicio (Dashboard)</span>
                </a>
                
                <a href="{{ route('admin.usuarios') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👤</span> <span>Gestión de Usuarios</span>
                </a>

                <a href="{{ route('admin.gestion_deudores') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👥</span> <span>Gestión de Deudores</span>
                </a>

                <a href="{{ route('admin.delegacion') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>⚖️</span> <span>Delegación de Carteras</span>
                </a>

                <!-- ACTIVO: PROMESAS DE PAGO -->
                <a href="{{ route('admin.promesas') }}" class="flex items-center space-x-3 text-white bg-[#1a1a1a] shadow-sm border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🤝</span> <span>Promesas de Pago</span>
                </a>

                <a href="{{ route('admin.rutas') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🗺️</span> <span>Rutas de Campo</span>
                </a>
                
                <a href="{{ route('admin.importar') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent hover:border-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 mt-4">
                    <span>📤</span> <span>Importar Cartera</span>
                </a>
            </nav>
        </div>
        
        <div class="p-4 border-t border-gray-800 space-y-3">
            <div class="flex items-center space-x-3 px-2">
                <div class="w-8 h-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center font-bold text-white uppercase text-xs">
                    {{ substr(Auth::user()->Nombre ?? 'US', 0, 2) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->Nombre ?? 'Usuario' }}</p>
                    <p class="text-[10px] text-gray-500 truncate">{{ Auth::user()->rol->Nombre_Rol ?? 'Administrador' }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-transparent border border-gray-800 text-gray-400 hover:text-red-400 hover:border-red-900/50 hover:bg-red-950/20 text-xs font-medium py-2 rounded-lg transition-all duration-300 flex items-center justify-center space-x-2">
                    <span>🚪</span> <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto ml-64">
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-medium text-gray-400">Control Financiero Global</h1>
            </div>
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            
            <!-- ALERTS -->
            @if(session('success'))
                <!-- Modificación: Se agregó la clase 'auto-dismiss-alert' -->
                <div class="bg-emerald-900/50 border border-emerald-500 text-emerald-200 px-4 py-3 rounded-lg relative auto-dismiss-alert" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <!-- Modificación: Se agregó la clase 'auto-dismiss-alert' -->
                <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded-lg relative auto-dismiss-alert" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Promesas de Pago Globales (PP)</h2>
                <p class="text-sm text-gray-500 mt-1">Supervisa todos los acuerdos de pago generados por los gestores y su cumplimiento.</p>
            </div>

            <!-- FILTROS -->
            <form action="{{ url()->current() }}" method="GET" class="mb-6 bg-[#121212] p-5 rounded-xl border border-gray-800 flex flex-wrap gap-4 items-end">
                
                <div class="w-48">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Fecha de Compromiso</label>
                    <input type="date" name="fecha_promesa" value="{{ $filtros['fecha_promesa'] ?? '' }}" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600" style="color-scheme: dark;">
                </div>

                <div class="w-48">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Nombre del Deudor</label>
                    <input type="text" name="deudor" value="{{ $filtros['deudor'] ?? '' }}" placeholder="Buscar deudor..." class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                </div>

                <div class="w-48">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Estatus de Promesa</label>
                    <select name="estatus_promesa" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                        <option value="Todos" {{ ($filtros['estatus_promesa'] ?? '') == 'Todos' ? 'selected' : '' }}>Todas / Histórico</option>
                        <option value="Pendiente" {{ ($filtros['estatus_promesa'] ?? 'Pendiente') == 'Pendiente' ? 'selected' : '' }}>Vigente / Pendiente</option>
                        <option value="Cumplida" {{ ($filtros['estatus_promesa'] ?? '') == 'Cumplida' ? 'selected' : '' }}>Cumplida (Pagada)</option>
                        <option value="Rota" {{ ($filtros['estatus_promesa'] ?? '') == 'Rota' ? 'selected' : '' }}>Incumplida (Promesa Rota)</option>
                    </select>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg flex items-center transition-colors">
                        Buscar
                    </button>
                    <a href="{{ url()->current() }}" class="text-sm text-gray-400 hover:text-white transition-colors cursor-pointer">Limpiar</a>
                </div>
            </form>

            <!-- TABLA DE PROMESAS -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden shadow-lg">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-4">Deudor / Cuenta</th>
                            <th scope="col" class="px-6 py-4 text-center">Monto Acordado</th>
                            <th scope="col" class="px-6 py-4">Fecha Acordada</th>
                            <th scope="col" class="px-6 py-4">Gestor Responsable</th>
                            <th scope="col" class="px-6 py-4 text-center">Estatus</th>
                            <th scope="col" class="px-6 py-4 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($promesas) && count($promesas) > 0)
                            @foreach($promesas as $promesa)
                                <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors cursor-pointer" onclick="toggleDetails('{{ $promesa->ID_Cuenta }}')">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-200">{{ $promesa->Nombre_completo ?? 'Desconocido' }}</p>
                                        <p class="text-[10px] text-gray-500">CTA: {{ $promesa->ID_Cuenta }}</p>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-emerald-400 font-mono font-medium text-center">
                                        $ {{ number_format($promesa->Monto_Acordado ?? 0, 2) }}
                                    </td>
                                    
                                    <!-- CELDA MODIFICADA: FECHA ACORDADA + DÍAS RESTANTES -->
                                    <td class="px-6 py-4">
                                        <div class="text-gray-300">
                                            {{ isset($promesa->Fecha_Limite) ? \Carbon\Carbon::parse($promesa->Fecha_Limite)->format('d/m/Y') : 'N/D' }}
                                        </div>
                                        @if(isset($promesa->dias_restantes) && ($promesa->Estatus_Promesa ?? '') != 'Cumplida' && ($promesa->Estatus_Promesa ?? '') != 'Rota')
                                            @if($promesa->dias_restantes > 0)
                                                <div class="text-[10px] text-blue-400 mt-0.5 font-medium">Faltan {{ $promesa->dias_restantes }} días</div>
                                            @elseif($promesa->dias_restantes == 0)
                                                <div class="text-[10px] text-yellow-500 mt-0.5 font-bold">Vence hoy</div>
                                            @else
                                                <div class="text-[10px] text-red-500 mt-0.5 font-bold">Vencida hace {{ abs($promesa->dias_restantes) }} días</div>
                                            @endif
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-gray-400">{{ $promesa->usuario_gestor ?? 'Sin Asignar' }}</td>
                                    
                                    <td class="px-6 py-4 text-center">
                                        @if(($promesa->Estatus_Promesa ?? '') == 'Cumplida')
                                            <span class="bg-emerald-900/30 text-emerald-400 text-xs px-2.5 py-1 rounded border border-emerald-800/50">Cumplida</span>
                                        @elseif(($promesa->Estatus_Promesa ?? '') == 'Rota')
                                            <span class="bg-red-900/30 text-red-400 text-xs px-2.5 py-1 rounded border border-red-800/50">Incumplida</span>
                                        @else
                                            <span class="bg-blue-900/30 text-blue-400 text-xs px-2.5 py-1 rounded border border-blue-800/50">Vigente</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 text-right">
                                        @if(($promesa->Estatus_Promesa ?? '') != 'Cumplida' && ($promesa->Estatus_Promesa ?? '') != 'Rota')
                                            <div class="flex flex-col items-end gap-2">
                                                <!-- BOTÓN CONFIRMAR PAGO -->
                                                <button type="button" onclick="event.stopPropagation(); openActionModal('Confirmar Pago', '{{ route('admin.promesas.pagada', $promesa->ID_Cuenta) }}', 'emerald')" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] uppercase font-bold py-1.5 px-3 rounded transition-colors w-full max-w-[130px] text-center">
                                                    Confirmar Pago
                                                </button>
                                                <!-- BOTÓN CAPTURAR NEGATIVA DE PAGO -->
                                                <button type="button" onclick="event.stopPropagation(); openActionModal('Capturar Negativa', '{{ route('admin.promesas.incumplida', $promesa->ID_Cuenta) }}', 'red')" class="bg-red-600 hover:bg-red-700 text-white text-[10px] uppercase font-bold py-1.5 px-3 rounded transition-colors w-full max-w-[130px] text-center">
                                                    Negativa Pago
                                                </button>
                                            </div>
                                        @else
                                            <span class="text-gray-600 text-xs italic">Cerrada</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- TARJETA DE DETALLES -->
                                <tr id="details-{{ $promesa->ID_Cuenta }}" class="hidden bg-[#0a0a0a] border-b border-gray-800/80 transition-all">
                                    <td colspan="6" class="p-6">
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                            
                                            <!-- Desglose de Deuda y Quita -->
                                            <div class="bg-[#121212] p-4 rounded-lg border border-gray-700/50">
                                                <h4 class="text-gray-500 text-[11px] font-bold uppercase tracking-wider mb-3">Análisis de Descuento</h4>
                                                <div class="space-y-1">
                                                    <p class="text-sm flex justify-between">
                                                        <span>Deuda Total:</span> 
                                                        <span class="text-white">$ {{ number_format($promesa->deuda_total, 2) }}</span>
                                                    </p>
                                                    <p class="text-sm flex justify-between">
                                                        <span>Monto Acordado:</span> 
                                                        <span class="text-emerald-400 font-bold">$ {{ number_format($promesa->Monto_Acordado, 2) }}</span>
                                                    </p>
                                                    <p class="text-sm flex justify-between mt-2 pt-2 border-t border-gray-800">
                                                        <span>Bucket:</span> 
                                                        <span class="text-blue-400 text-right">{{ $promesa->Nombre_Bucket ?? 'Sin asignar' }}</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Límites de Quita -->
                                            <div class="bg-[#121212] p-4 rounded-lg border border-gray-700/50">
                                                <h4 class="text-gray-500 text-[11px] font-bold uppercase tracking-wider mb-3">Límites de Quita</h4>
                                                <div class="space-y-2">
                                                    <div class="flex justify-between items-center bg-[#1a1a1a] p-2 rounded border border-gray-800">
                                                        <span class="text-xs text-gray-400">Q. Máxima ({{ number_format($promesa->porcentaje_maximo ?? 0, 0) }}%)</span>
                                                        <span class="text-sm font-bold text-emerald-400">$ {{ number_format($promesa->pago_minimo ?? 0, 2) }}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center bg-[#1a1a1a] p-2 rounded border border-gray-800">
                                                        <span class="text-xs text-gray-400">Q. Mínima ({{ number_format($promesa->porcentaje_minimo ?? 0, 0) }}%)</span>
                                                        <span class="text-sm font-bold text-yellow-500">$ {{ number_format($promesa->pago_maximo ?? 0, 2) }}</span>
                                                    </div>
                                                    <p class="text-[9px] text-gray-500 mt-1 leading-tight">*Montos correspondientes al pago sugerido según los porcentajes del sistema.</p>
                                                </div>
                                            </div>

                                            <!-- Información del Deudor -->
                                            <div class="bg-[#121212] p-4 rounded-lg border border-gray-700/50">
                                                <h4 class="text-gray-500 text-[11px] font-bold uppercase tracking-wider mb-3">Datos de Contacto</h4>
                                                <div class="space-y-1 text-sm">
                                                    <p><span class="text-gray-500">Teléfono:</span> {{ $promesa->Telefono_Principal ?? 'No registrado' }}</p>
                                                    <p><span class="text-gray-500">Correo:</span> {{ $promesa->Correo ?? 'No registrado' }}</p>
                                                    <p class="mt-2 text-xs text-gray-400 whitespace-normal break-words"><span class="text-gray-500">Dir:</span> {{ $promesa->Calle_Numero ?? '' }}, {{ $promesa->Colonia ?? '' }}</p>
                                                </div>
                                            </div>

                                            <!-- Documento -->
                                            <div class="bg-[#121212] p-4 rounded-lg border border-gray-700/50 flex flex-col justify-center items-center text-center">
                                                @if($promesa->s3_url)
                                                    <h4 class="text-gray-400 text-xs mb-3">Carta Convenio</h4>
                                                    <a href="{{ $promesa->s3_url }}" target="_blank" onclick="event.stopPropagation();" class="bg-[#1a1a1a] hover:bg-gray-800 border border-gray-700 text-blue-400 font-medium py-2 px-4 rounded text-sm flex items-center gap-2 transition-all">
                                                        📄 Carta Convenio
                                                    </a>
                                                @else
                                                    <div class="text-gray-600 flex flex-col items-center">
                                                        <span class="text-2xl mb-1">📁</span>
                                                        <span class="text-sm">Sin documento adjunto</span>
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">No se encontraron promesas de pago registradas.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 w-full pb-8">
                @if(isset($promesas) && $promesas instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $promesas->appends(request()->query())->links() }}
                @endif
            </div>

        </div>
    </main>

    <!-- MODAL DINÁMICO PARA ACCIONES -->
    <div id="actionModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70 backdrop-blur-sm transition-opacity" onclick="closeActionModal()">
        <div class="bg-[#121212] border border-gray-700 rounded-xl shadow-2xl w-full max-w-md p-6 transform transition-all" onclick="event.stopPropagation();">
            <div class="flex justify-between items-center mb-4">
                <h3 id="modalTitle" class="text-lg font-bold text-white">Confirmar Acción</h3>
                <button type="button" onclick="closeActionModal()" class="text-gray-400 hover:text-white text-xl font-bold">
                    &times;
                </button>
            </div>
            
            <form id="actionForm" method="POST" action="">
                @csrf
                <div class="mb-4">
                    <label for="comentario" class="block text-sm font-medium text-gray-400 mb-2">Comentario / Justificación</label>
                    <textarea id="comentario" name="comentario" rows="4" required class="w-full bg-black text-white border border-gray-700 rounded-lg p-3 text-sm focus:ring-blue-600 focus:border-blue-600" placeholder="Escribe aquí los detalles u observaciones..."></textarea>
                </div>
                
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeActionModal()" class="px-4 py-2 bg-transparent border border-gray-700 text-gray-400 rounded-lg hover:bg-gray-800 hover:text-white transition-colors text-sm font-medium">
                        Cancelar
                    </button>
                    <button type="submit" id="modalSubmitBtn" class="px-4 py-2 text-white font-bold rounded-lg text-sm transition-colors">
                        Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            const detailsRow = document.getElementById(`details-${id}`);
            if (detailsRow.classList.contains('hidden')) {
                detailsRow.classList.remove('hidden');
            } else {
                detailsRow.classList.add('hidden');
            }
        }

        function openActionModal(titleText, formAction, colorTheme) {
            const modal = document.getElementById('actionModal');
            const form = document.getElementById('actionForm');
            const title = document.getElementById('modalTitle');
            const btn = document.getElementById('modalSubmitBtn');
            const textarea = document.getElementById('comentario');
            
            // Configurar formulario
            form.action = formAction;
            title.innerText = titleText;
            textarea.value = ''; // Limpiar el área de texto
            
            // Configurar estilos del botón dependiendo de la acción
            btn.className = 'px-4 py-2 text-white font-bold rounded-lg text-sm transition-colors';
            if (colorTheme === 'emerald') {
                btn.classList.add('bg-emerald-600', 'hover:bg-emerald-700');
            } else if (colorTheme === 'red') {
                btn.classList.add('bg-red-600', 'hover:bg-red-700');
            }
            
            // Mostrar modal
            modal.classList.remove('hidden');
            setTimeout(() => textarea.focus(), 100);
        }

        function closeActionModal() {
            document.getElementById('actionModal').classList.add('hidden');
        }

        // Modificación: Script para ocultar las alertas automáticamente después de 5 segundos
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.auto-dismiss-alert');
            
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    // Aplicar una transición suave para la opacidad
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    
                    // Eliminar el elemento del DOM después de que termine la transición
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 5000); // 5000 milisegundos = 5 segundos
            });
        });
    </script>
</body>
</html>