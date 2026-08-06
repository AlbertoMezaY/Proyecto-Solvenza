@extends('abogado')

@section('title', 'Inicio - Dashboard')

@section('content')
    <div>
        <h2 class="text-2xl font-bold text-white tracking-wide">Bienvenido de nuevo, {{ Auth::user()->Nombre }}</h2>
        <p class="text-xs text-gray-500 mt-1">Aquí está el resumen operativo de las carteras de cobranza para hoy.</p>
    </div>

    <!-- Ajustamos el grid a 3 columnas para que las 6 tarjetas encajen perfectamente en 2 filas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Tarjeta 1: Total de Cuentas -->
        <a href="{{ route('abogado.deudores') }}" class="block bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-500 hover:bg-gray-900 transition-all duration-300 cursor-pointer group">
            <p class="text-xs font-medium text-gray-500 group-hover:text-gray-400 uppercase tracking-wider transition-colors">Total de Cuentas</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">{{ $totalCuentas ?? 0 }}</h3>
            <span class="text-[10px] text-gray-600">Por gestionar (excluye pagadas)</span>
        </a>
        
        <!-- Tarjeta 2: Monto Recuperado del Mes -->
        <button type="button" onclick="document.getElementById('modal-lista-recuperados').classList.remove('hidden')" class="text-left w-full block bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-green-500 hover:bg-gray-900 transition-all duration-300 cursor-pointer group">
            <p class="text-xs font-medium text-gray-500 group-hover:text-green-400 uppercase tracking-wider transition-colors">Monto Recuperado del Mes</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">${{ number_format($montoRecuperadoMes ?? 0, 2) }}</h3>
            <span class="text-[10px] text-green-500/80">Ver cuentas liquidadas</span>
        </button>
        
        <!-- Tarjeta 3: Promesas de Pago del Mes -->
        <a href="{{ route('abogado.promesas') }}" class="block bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-yellow-500 hover:bg-gray-900 transition-all duration-300 cursor-pointer group">
            <p class="text-xs font-medium text-gray-500 group-hover:text-yellow-400 uppercase tracking-wider transition-colors">Promesas de Pago del Mes</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">{{ $promesasMes ?? 0 }}</h3>
            <span class="text-[10px] text-gray-600">Acuerdos vigentes registrados</span>
        </a>
        
        <!-- Tarjeta 4: Rutas Activas -->
        <a href="{{ route('abogado.rutas') }}" class="block bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-blue-500 hover:bg-gray-900 transition-all duration-300 cursor-pointer group">
            <p class="text-xs font-medium text-gray-500 group-hover:text-blue-400 uppercase tracking-wider transition-colors">Gestores en Campo</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">{{ $rutasActivas ?? 0 }}</h3>
            <span class="text-[10px] text-blue-500/80">Rutas activas (Clic para ver)</span>
        </a>

        <!-- NUEVA Tarjeta 5: Quita Máxima -->
        <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Quita Máxima</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">${{ number_format($totalQuitaMaxima ?? 0, 2) }}</h3>
            <span class="text-[10px] text-gray-600">Por recuperar del mes</span>
        </div>

        <!-- NUEVA Tarjeta 6: Quita Mínima -->
        <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Quita Mínima</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">${{ number_format($totalQuitaMinima ?? 0, 2) }}</h3>
            <span class="text-[10px] text-gray-600">Por recuperar del mes</span>
        </div>
        
    </div>

    <div class="bg-[#121212] border border-gray-800 rounded-xl p-8 text-center text-gray-600 py-16">
        <span class="text-3xl">🗂️</span>
        <p class="mt-4 text-sm font-medium text-gray-400">No hay gestiones recientes en cola</p>
        <p class="text-xs text-gray-600 max-w-sm mx-auto mt-1">Cuando los gestores registren llamadas o visitas en campo, los flujos aparecerán reflejados en tiempo real aquí.</p>
    </div>

    <!-- MODAL 1: Lista de Cuentas Recuperadas -->
    <div id="modal-lista-recuperados" class="fixed inset-0 z-40 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
        <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-4xl my-auto">
            <div class="flex justify-between items-center border-b border-gray-700 p-4">
                <h2 class="text-xl font-bold text-green-400">Cuentas Recuperadas este Mes</h2>
                <button type="button" onclick="document.getElementById('modal-lista-recuperados').classList.add('hidden')" class="text-gray-400 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto rounded-lg border border-gray-800">
                    <table class="w-full whitespace-nowrap text-left text-sm text-gray-300">
                        <thead class="bg-gray-950 uppercase text-gray-500 font-semibold text-xs border-b border-gray-800">
                            <tr>
                                <th class="px-6 py-4">Cuenta / Nombre</th>
                                <th class="px-6 py-4">Banco</th>
                                <th class="px-6 py-4">Monto Recuperado</th>
                                <th class="px-6 py-4">Fecha de Liquidación</th>
                                <th class="px-6 py-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($cuentasRecuperadas as $cuenta)
                                <tr class="hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-white">{{ $cuenta->Nombre_completo }}</div>
                                        <div class="text-xs text-gray-500">ID Cuenta: {{ $cuenta->ID_Cuenta }}</div>
                                    </td>
                                    <td class="px-6 py-4">{{ $cuenta->banco }}</td>
                                    <td class="px-6 py-4 text-green-400 font-bold">${{ number_format($cuenta->Monto_Acordado, 2) }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($cuenta->fecha_pago)->format('d/m/Y h:i A') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <button type="button" 
                                            class="btn-ver-detalle inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded transition-colors"
                                            data-cuenta="{{ json_encode($cuenta) }}">
                                            Ver Detalles
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No se han registrado cuentas pagadas este mes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: Detalle de la Cuenta Recuperada -->
    <div id="modal-detalle-recuperado" class="fixed inset-0 z-50 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
        <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-5xl my-auto">
            <div class="flex justify-between items-center border-b border-gray-700 p-4">
                <div class="flex items-center gap-3">
                    <button type="button" id="btn-volver-lista" class="text-gray-400 hover:text-white transition flex items-center gap-1 text-sm font-bold bg-gray-800 px-3 py-1 rounded">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        Volver
                    </button>
                    <h2 class="text-xl font-bold text-white">Detalles del Cliente Liquidado</h2>
                </div>
                <button type="button" id="btn-cerrar-detalle" class="text-gray-400 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 text-sm text-gray-300">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                        <h3 class="text-lg font-semibold text-blue-400 mb-4 border-b border-gray-700 pb-2">Datos del Cliente</h3>
                        <ul class="space-y-2">
                            <li><span class="font-bold text-gray-500">Nombre:</span> <span id="d-nombre"></span></li>
                            <li><span class="font-bold text-gray-500">RFC/CURP:</span> <span id="d-rfc"></span></li>
                            <li><span class="font-bold text-gray-500">Teléfono:</span> <span id="d-telefono"></span></li>
                            <li><span class="font-bold text-gray-500">Correo:</span> <span id="d-correo"></span></li>
                            <li><span class="font-bold text-gray-500">Dirección:</span> <span id="d-calle"></span>, <span id="d-colonia"></span>, C.P. <span id="d-cp"></span></li>
                        </ul>
                    </div>

                    <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                        <h3 class="text-lg font-semibold text-green-400 mb-4 border-b border-gray-700 pb-2">Resumen de Liquidación</h3>
                        <ul class="space-y-2">
                            <li><span class="font-bold text-gray-500">Banco Origen:</span> <span id="d-banco"></span></li>
                            <li><span class="font-bold text-gray-500">Núm. Tarjeta:</span> <span id="d-tarjeta"></span> (<span id="d-tipo-tarjeta"></span>)</li>
                            <li><span class="font-bold text-gray-500">Quita Máxima Original:</span> $<span id="d-quita-maxima"></span></li>
                            <li><span class="font-bold text-gray-500">Quita Mínima Original:</span> $<span id="d-quita-minima"></span></li>
                            <li class="border-t border-gray-700 mt-2 pt-2"><span class="font-bold text-gray-500">Monto Final Recuperado:</span> <span class="text-green-400 font-bold text-lg">$<span id="d-monto-recuperado"></span></span></li>
                            <li><span class="font-bold text-gray-500">Fecha de Liquidación:</span> <span class="text-white font-bold" id="d-fecha-pago"></span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts para controlar los modales -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalLista = document.getElementById('modal-lista-recuperados');
            const modalDetalle = document.getElementById('modal-detalle-recuperado');
            const btnVolver = document.getElementById('btn-volver-lista');
            const btnCerrarDetalle = document.getElementById('btn-cerrar-detalle');
            const formatterVisual = new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // Al hacer clic en "Ver Detalles" en la tabla
            document.querySelectorAll('.btn-ver-detalle').forEach(button => {
                button.addEventListener('click', function() {
                    const data = JSON.parse(this.getAttribute('data-cuenta'));

                    // Llenar modal de detalle
                    document.getElementById('d-nombre').textContent = data.Nombre_completo || 'N/A';
                    document.getElementById('d-rfc').textContent = data.RFC_CURP || 'N/A';
                    document.getElementById('d-telefono').textContent = data.Telefono_Principal || 'N/A';
                    document.getElementById('d-correo').textContent = data.Correo || 'N/A';
                    document.getElementById('d-calle').textContent = data.Calle_Numero || 'N/A';
                    document.getElementById('d-colonia').textContent = data.Colonia || 'N/A';
                    document.getElementById('d-cp').textContent = data.CP || 'N/A';
                    
                    document.getElementById('d-banco').textContent = data.banco || 'N/A';
                    document.getElementById('d-tarjeta').textContent = data.Numero_Tarjeta || 'N/A';
                    document.getElementById('d-tipo-tarjeta').textContent = data.Tipo_Tarjeta || 'N/A';
                    document.getElementById('d-quita-maxima').textContent = formatterVisual.format(data.quita_maxima || 0);
                    document.getElementById('d-quita-minima').textContent = formatterVisual.format(data.quita_minima || 0);
                    document.getElementById('d-monto-recuperado').textContent = formatterVisual.format(data.Monto_Acordado || 0);
                    
                    // Formatear fecha
                    const fecha = new Date(data.fecha_pago);
                    document.getElementById('d-fecha-pago').textContent = fecha.toLocaleDateString('es-MX') + ' ' + fecha.toLocaleTimeString('es-MX');

                    // Cambiar entre modales
                    modalLista.classList.add('hidden');
                    modalDetalle.classList.remove('hidden');
                });
            });

            // Botón volver
            btnVolver.addEventListener('click', () => {
                modalDetalle.classList.add('hidden');
                modalLista.classList.remove('hidden');
            });

            // Cerrar modal detalle
            btnCerrarDetalle.addEventListener('click', () => {
                modalDetalle.classList.add('hidden');
            });
        });
    </script>
@endsection