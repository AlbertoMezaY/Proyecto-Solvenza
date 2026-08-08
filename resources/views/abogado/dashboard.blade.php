@extends('abogado')

@section('title', 'Inicio - Dashboard')

@section('content')
    <div>
        <h2 class="text-2xl font-bold text-white tracking-wide">Bienvenido de nuevo, {{ Auth::user()->Nombre ?? 'Abogado' }}</h2>
        <p class="text-xs text-gray-500 mt-1">Aquí está el resumen operativo de las carteras de cobranza</p>
    </div>

    <!-- Grid ajustado a 3 columnas para alinear perfectamente las 6 tarjetas restantes -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
        
        <!-- Tarjeta 1 (Fila 1, Columna 1): Total de Cuentas -->
        <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl transition-all duration-300">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total de Cuentas</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">{{ $totalCuentas ?? 0 }}</h3>
            <span class="text-[10px] text-gray-600">Universo asignado</span>
        </div>

        <!-- Tarjeta 2 (Fila 1, Columna 2): Pendientes Hoy -->
        <a href="{{ route('abogado.deudores') }}" class="block bg-blue-900/10 border border-blue-900/50 p-6 rounded-xl hover:border-blue-500 hover:bg-blue-900/20 transition-all duration-300 cursor-pointer group">
            <p class="text-[11px] font-medium text-blue-500 group-hover:text-blue-400 uppercase tracking-wider transition-colors">Pendientes Hoy</p>
            <h3 class="text-2xl font-bold text-blue-400 mt-2 font-mono">{{ $pendientesHoy ?? 0 }}</h3>
            <span class="text-[10px] text-blue-500/70">Faltan por contactar hoy</span>
        </a>
        
        <!-- Tarjeta 3 (Fila 1, Columna 3): Promesas de Pago del Mes -->
        <a href="{{ route('abogado.promesas') }}" class="block bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-yellow-500 hover:bg-gray-900 transition-all duration-300 cursor-pointer group">
            <p class="text-[11px] font-medium text-gray-500 group-hover:text-yellow-400 uppercase tracking-wider transition-colors">Promesas del Mes</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">{{ $promesasMes ?? 0 }}</h3>
            <span class="text-[10px] text-gray-600">Acuerdos vigentes</span>
        </a>

        <!-- Tarjeta 4 (Fila 2, Columna 1): Quita Máxima -->
        <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total Quita Máx.</p>
            <h3 class="text-xl font-bold text-white mt-2 font-mono">${{ number_format($totalQuitaMaxima ?? 0, 2) }}</h3>
            <span class="text-[10px] text-gray-600">Por recuperar</span>
        </div>

        <!-- Tarjeta 5 (Fila 2, Columna 2): Quita Mínima -->
        <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
            <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total Quita Mínima</p>
            <h3 class="text-xl font-bold text-white mt-2 font-mono">${{ number_format($totalQuitaMinima ?? 0, 2) }}</h3>
            <span class="text-[10px] text-gray-600">Por recuperar del mes</span>
        </div>

        <!-- Tarjeta 6 (Fila 2, Columna 3): Monto Recuperado del Mes (Justo debajo de Promesas del Mes) -->
        <button type="button" onclick="document.getElementById('modal-lista-recuperados').classList.remove('hidden')" class="text-left w-full block bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-green-500 hover:bg-gray-900 transition-all duration-300 cursor-pointer group">
            <p class="text-[11px] font-medium text-gray-500 group-hover:text-green-400 uppercase tracking-wider transition-colors">Recuperado del Mes</p>
            <h3 class="text-2xl font-bold text-white mt-2 font-mono">${{ number_format($montoRecuperadoMes ?? 0, 2) }}</h3>
            <span class="text-[10px] text-green-500/80">Ver liquidadas</span>
        </button>
    </div>

    <!-- SECCIÓN: Cuentas Prioritarias por Gestionar -->
    <div class="mt-8 bg-[#121212] border border-gray-800 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-800 flex justify-between items-center bg-gray-900/50">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <span class="text-red-500">🔥</span> Cuentas Prioritarias por Gestionar
                </h3>
                <p class="text-xs text-gray-500 mt-1">Cuentas con mayor atraso y estatus operativos críticos (Top 5).</p>
            </div>
            <span class="bg-red-500/10 text-red-400 border border-red-500/20 text-xs px-3 py-1 rounded-full font-bold">
                {{ count($cuentasPrioritarias) }} Asignadas
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm text-gray-300">
                <thead class="bg-black/40 uppercase text-gray-500 font-semibold text-[10px] tracking-wider border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4">Deudor / Cuenta</th>
                        <th class="px-6 py-4">Estatus Actual</th>
                        <th class="px-6 py-4 text-center">Días de Mora</th>
                        <th class="px-6 py-4">Saldo Actual</th>
                        <th class="px-6 py-4 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($cuentasPrioritarias as $prioritaria)
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-white">{{ $prioritaria->Nombre_Completo }}</div>
                                <div class="text-[11px] text-gray-500">Cuenta ID: #{{ $prioritaria->ID_Cuenta }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-gray-800 text-gray-300 border border-gray-700">
                                    {{ $prioritaria->Nombre_Estatus }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-red-400 font-bold font-mono">{{ $prioritaria->Dias_Mora }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-gray-300">
                                ${{ number_format($prioritaria->Saldo_Actual, 2) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('abogado.deudores', ['buscar_cuenta' => $prioritaria->ID_Cuenta]) }}" 
                                   class="inline-flex items-center justify-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold rounded transition-colors shadow-lg shadow-indigo-900/20">
                                    Gestionar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <span class="text-3xl block mb-2">🎉</span>
                                <p class="text-sm font-medium text-gray-400">¡Al día!</p>
                                <p class="text-xs text-gray-600 mt-1">No tienes cuentas prioritarias pendientes de los estatus críticos.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL 1: Lista de Cuentas Recuperadas -->
    <div id="modal-lista-recuperados" class="fixed inset-0 z-40 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
        <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-4xl my-auto">
            <div class="flex justify-between items-center border-b border-gray-700 p-4 bg-gray-900/50">
                <h2 class="text-xl font-bold text-green-400 flex items-center gap-2">
                    <span>✅</span> Cuentas Recuperadas este Mes
                </h2>
                <button type="button" onclick="document.getElementById('modal-lista-recuperados').classList.add('hidden')" class="text-gray-400 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <!-- Cuerpo del Modal -->
            <div class="p-0 overflow-x-auto max-h-[70vh]">
                <table class="w-full whitespace-nowrap text-left text-sm text-gray-300">
                    <thead class="bg-black/40 uppercase text-gray-500 font-semibold text-[10px] tracking-wider border-b border-gray-800">
                        <tr>
                            <th class="px-6 py-4">Deudor / Cuenta</th>
                            <th class="px-6 py-4 text-center">Fecha de Pago</th>
                            <th class="px-6 py-4 text-right">Monto Recuperado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse($cuentasRecuperadas as $cuenta)
                            <tr class="hover:bg-gray-800/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $cuenta->Nombre_Completo }}</div>
                                    <div class="text-[11px] text-gray-500">Cuenta ID: #{{ $cuenta->ID_Cuenta }} | Banco: {{ $cuenta->banco ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-400">
                                    {{ \Carbon\Carbon::parse($cuenta->fecha_pago)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="font-mono text-green-400 font-bold text-base">
                                        ${{ number_format($cuenta->Monto_Acordado, 2) }}
                                    </div>
                                    <!-- CÁLCULO DE PORCENTAJE DE LA QUITA MÁXIMA -->
                                    @if(isset($cuenta->quita_maxima) && $cuenta->quita_maxima > 0)
                                        <div class="text-[11px] text-gray-500 mt-1">
                                            Recuperado: <span class="text-gray-300">{{ number_format(($cuenta->Monto_Acordado / $cuenta->quita_maxima) * 100, 2) }}%</span> de Quita Máx.
                                        </div>
                                    @else
                                        <div class="text-[11px] text-gray-600 mt-1">
                                            Sin quita máxima registrada
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <span class="text-3xl block mb-2">📂</span>
                                    <p class="text-sm font-medium text-gray-400">Sin recuperaciones aún</p>
                                    <p class="text-xs text-gray-600 mt-1">No hay cuentas liquidadas en lo que va del mes.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Fin del Cuerpo del Modal -->
        </div>
    </div>

@endsection