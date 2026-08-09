<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">

    <!-- BARRA LATERAL (Sin cambios) -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex shrink-0">
        <div>
           <div class="p-6 border-b border-gray-800 flex items-center gap-3">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Solvenza" style="width: 50px; height: auto;">
                <div>
                    <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
                </div>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 bg-white text-black px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 shadow-sm">
                    <span>📊</span>
                    <span>Inicio (Dashboard)</span>
                </a>
                
                <a href="{{ route('admin.usuarios') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👨‍💻</span>
                    <span>Gestión de Usuarios</span>
                </a>
                
                <a href="{{ route('admin.gestion_deudores') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👥</span>
                    <span>Gestión de Deudores</span>
                </a>

                <a href="{{ route('admin.delegacion') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>⚖️</span>
                    <span>Delegación de Carteras</span>
                </a>
                
                <a href="{{ route('admin.promesas') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🤝</span> <span>Promesas de Pago</span>
                </a>

                <a href="{{ route('admin.rutas') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🗺️</span> <span>Rutas de Campo</span>
                </a>
                
                <a href="{{ route('admin.importar') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent hover:border-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 mt-4">
                    <span>📤</span>
                    <span>Importar Cartera</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-gray-800 space-y-3">
            <div class="flex items-center space-x-3 px-2">
                <div class="w-8 h-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center font-bold text-white uppercase text-xs">
                    {{ substr(Auth::user()->Nombre ?? 'U', 0, 2) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->Nombre ?? 'Usuario' }}</p>
                    <p class="text-[10px] text-gray-500 truncate">{{ Auth::user()->rol->Nombre_Rol ?? 'Gestor' }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-transparent border border-gray-800 text-gray-400 hover:text-red-400 hover:border-red-900/50 hover:bg-red-950/20 text-xs font-medium py-2 rounded-lg transition-all duration-300 flex items-center justify-center space-x-2">
                    <span>🚪</span>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center sticky top-0 z-10">
            <div class="flex items-center space-x-2">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-semibold text-gray-400 hidden sm:block">Panel de Control General</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <div class="p-8 space-y-8 max-w-7xl w-full mx-auto">
            
            <div class="pb-2 border-b border-gray-800/50">
                <h2 class="text-2xl font-bold text-white tracking-wide">Bienvenido de nuevo, {{ Auth::user()->Nombre ?? 'Usuario' }}</h2>
                <p class="text-xs text-gray-500 mt-1">Aquí está el resumen operativo de las carteras de cobranza</p>
            </div>

            <!-- ZONA SUPERIOR: KPIs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                
                <div class="bg-[#121212] border border-gray-800 p-5 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total de Cuentas</p>
                    <h3 class="text-2xl font-bold text-white mt-1 font-mono">{{ number_format($totalCuentas ?? 0) }}</h3>
                    <span class="text-[10px] text-gray-600">Registradas en el sistema</span>
                </div>

                <a href="{{ route('admin.gestion_deudores', ['estado' => 'Asignado']) }}" class="block bg-[#121212] border border-gray-800 p-5 rounded-xl hover:border-gray-700 hover:bg-[#1a1a1a] transition-all duration-300 cursor-pointer group">
                    <div class="flex justify-between items-start">
                        <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider group-hover:text-emerald-500/80 transition">Cuentas Asignadas</p>
                        <span class="text-gray-700 group-hover:text-gray-500 text-xs">&rarr;</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mt-1 font-mono">{{ number_format($cuentasAsignadas ?? 0) }}</h3>
                    <span class="text-[10px] text-emerald-500/80">Delegadas a abogados</span>
                </a>

                <a href="{{ route('admin.delegacion', ['banco' => 'Todos', 'estado' => 'Sin Asignar', 'ordenar_por' => 'mayor_menor']) }}" class="block bg-[#121212] border border-gray-800 p-5 rounded-xl hover:border-gray-700 hover:bg-[#1a1a1a] transition-all duration-300 relative overflow-hidden cursor-pointer group">
                    <div class="flex justify-between items-start">
                        <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider group-hover:text-amber-500/80 transition">Cuentas Sin Asignar</p>
                        <span class="text-gray-700 group-hover:text-gray-500 text-xs">&rarr;</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mt-1 font-mono">{{ number_format($cuentasSinAsignar ?? 0) }}</h3>
                    <span class="text-[10px] text-amber-500/80">Pendientes de delegar</span>
                    @if(($cuentasSinAsignar ?? 0) > 0)
                        <div class="absolute top-0 right-0 w-1.5 h-full bg-amber-500/20 border-l border-amber-500/50"></div>
                    @endif
                </a>
                
                <div class="bg-[#121212] border border-gray-800 p-5 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total Quita Máxima</p>
                    <h3 class="text-2xl font-bold text-white mt-1 font-mono">${{ number_format($sumQuitaMaxima ?? 0, 2) }}</h3>
                    <span class="text-[10px] text-emerald-500/80">En todo el sistema</span>
                </div>

                <div class="bg-[#121212] border border-gray-800 p-5 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider">Total Quita Mínima</p>
                    <h3 class="text-2xl font-bold text-white mt-1 font-mono">${{ number_format($sumQuitaMinima ?? 0, 2) }}</h3>
                    <span class="text-[10px] text-amber-500/80">En todo el sistema</span>
                </div>
                
                <!-- KPI ACTUALIZADO: Rutas Activas ahora es un enlace -->
                <a href="{{ route('admin.rutas') }}" class="block bg-[#121212] border border-gray-800 p-5 rounded-xl hover:border-gray-700 hover:bg-[#1a1a1a] transition-all duration-300 cursor-pointer group">
                    <div class="flex justify-between items-start">
                        <p class="text-[11px] font-medium text-gray-500 uppercase tracking-wider group-hover:text-blue-500/80 transition">Rutas Activas</p>
                        <span class="text-gray-700 group-hover:text-gray-500 text-xs">&rarr;</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mt-1 font-mono">{{ number_format($rutasActivas ?? 0) }}</h3>
                    <span class="text-[10px] text-blue-500/80">Gestores en campo hoy</span>
                </a>

            </div>

            <!-- ZONA INFERIOR: PANELES DETALLADOS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-4">
                
                <!-- COLUMNA PRINCIPAL -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Panel Izquierdo: Últimas Gestiones -->
                    <div class="bg-[#121212] border border-gray-800 rounded-xl flex flex-col">
                            <div class="p-5 border-b border-gray-800 flex justify-between items-center">
                                <h4 class="text-sm font-semibold text-gray-300">Últimas Gestiones</h4>
                                <a href="{{ route('admin.gestion_deudores', ['estado' => 'Asignado']) }}" class="text-[10px] text-gray-500 hover:text-white transition uppercase tracking-wider cursor-pointer">
                                    Ver todas
                                </a>
                            </div>
                        <div class="p-0 overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#1a1a1a] text-[10px] uppercase tracking-wider text-gray-500">
                                        <th class="py-3 px-5 font-medium">Hora</th>
                                        <th class="py-3 px-5 font-medium">Deudor</th>
                                        <th class="py-3 px-5 font-medium">Gestor</th>
                                        <th class="py-3 px-5 font-medium text-right">Resultado</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs text-gray-300">
                                    @forelse($ultimasGestiones as $gestion)
                                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                                            <td class="py-3 px-5 text-gray-500 whitespace-nowrap">
                                                {{ $gestion->updated_at ? $gestion->updated_at->diffForHumans() : 'N/D' }}
                                            </td>
                                            <td class="py-3 px-5">
                                                {{ $gestion->deudor->Nombre_Completo ?? $gestion->deudor->Nombre ?? 'Desconocido' }}
                                            </td>
                                            <td class="py-3 px-5">
                                                {{ $gestion->usuarioAsignado->Nombre ?? 'Sin Asignar' }}
                                            </td>
                                            <td class="py-3 px-5 text-right">
                                                <span class="bg-gray-800 text-gray-300 px-2.5 py-1 rounded-sm text-[10px] border border-gray-700">
                                                    {{ $gestion->estatus->Nombre_Estatus ?? 'Sin Estatus' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-3 px-5 text-center text-gray-500">No hay gestiones recientes registradas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- NUEVO PANEL: Explorador Global de Cuentas (Sustituye a Promesas) -->
                    <div class="bg-[#121212] border border-gray-800 rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-sm font-semibold text-gray-300">Explorador de Cuentas</h4>
                            </div>
                            <p class="text-xs text-gray-500 mb-5">Busca rápidamente cualquier cuenta en el sistema</p>
                            
                            <!-- Asume que tu ruta gestion_deudores acepta un input 'buscar' -->
                            <form action="{{ route('admin.gestion_deudores') }}" method="GET" class="flex gap-3 mb-4">
                                <input type="text" name="buscar" placeholder="Buscar por Nombre, ID o Teléfono..." class="flex-1 bg-[#1a1a1a] border border-gray-700 rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Buscar
                                </button>
                            </form>
                        </div>

                        <div class="pt-4 border-t border-gray-800 flex justify-between items-center">
                            <span class="text-[11px] text-gray-500">Universo total: <strong class="text-white">{{ number_format($totalCuentas ?? 0) }} cuentas</strong></span>
                            <a href="{{ route('admin.gestion_deudores') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors flex items-center gap-1 group">
                                Ver directorio completo <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- COLUMNA LATERAL (Sin cambios) -->
                <div class="space-y-6">
                    
                    <div class="bg-[#121212] border border-gray-800 rounded-xl p-5">
                        <h4 class="text-sm font-semibold text-gray-300 mb-1">Cartera por Banco</h4>
                        <p class="text-[10px] text-gray-500 mb-4 uppercase tracking-wider">Media de Quitas</p>
                        <div class="space-y-5 text-xs">
                            
                            @forelse($carteraPorBanco as $index => $cartera)
                                @php
                                    $porcentaje = $totalMontoOriginal > 0 ? ($cartera->total_monto / $totalMontoOriginal) * 100 : 0;
                                    $colores = ['bg-red-600', 'bg-blue-600', 'bg-emerald-500', 'bg-amber-500', 'bg-purple-500', 'bg-cyan-500'];
                                    $colorBarra = $colores[$index % count($colores)];
                                @endphp
                                
                                <div>
                                    <div class="flex justify-between text-gray-400 mb-2">
                                        <span>{{ $cartera->Banco_Origen ?: 'Sin Banco' }}</span>
                                        <span class="text-white font-mono">${{ number_format($cartera->total_monto, 2) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-800 rounded-full h-1.5 overflow-hidden">
                                        <div class="{{ $colorBarra }} h-full rounded-full" style="width: {{ $porcentaje }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-gray-500 text-xs py-4">
                                    No hay datos de cartera registrados.
                                </div>
                            @endforelse

                        </div>
                    </div>

                    <div class="bg-[#121212] border border-gray-800 rounded-xl p-5">
                        <h4 class="text-sm font-semibold text-gray-300 mb-5">Top de Cuentas por Cobrar</h4>
                        <div class="space-y-4">
                            
                            @forelse($topCuentasPorCobrar as $cuenta)
                                <div class="flex items-center space-x-3 p-2 hover:bg-[#1a1a1a] rounded-lg transition-colors cursor-default">
                                    <div class="flex-1 overflow-hidden">
                                        <p class="text-xs font-medium text-white truncate">
                                            {{ $cuenta->deudor->Nombre_Completo ?? $cuenta->deudor->Nombre ?? 'Desconocido' }}
                                        </p>
                                        <p class="text-[10px] text-gray-500 truncate mt-0.5">
                                            Status: <span class="text-gray-400">{{ $cuenta->estatus->Nombre_Estatus ?? 'Sin Estatus' }}</span>
                                        </p>
                                    </div>
                                    <div class="text-xs text-amber-500/90 font-mono bg-amber-500/10 px-2 py-1 rounded border border-amber-500/20 whitespace-nowrap">
                                        ${{ number_format($cuenta->Quita_Maxima, 2) }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-gray-500 text-xs py-4">
                                    No hay cuentas por cobrar registradas.
                                </div>
                            @endforelse

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

</body>
</html>