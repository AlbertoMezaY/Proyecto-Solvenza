<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Promesas de Pago</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex relative pb-24">

    <!-- BARRA LATERAL -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex fixed h-full z-10">
        <div>
            <div class="p-6 border-b border-gray-800">
                <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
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
                <h1 class="text-sm font-medium text-gray-400">Control Financiero</h1>
            </div>
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Promesas de Pago (PP)</h2>
                <p class="text-sm text-gray-500 mt-1">Supervisa los acuerdos de pago generados por los gestores y su cumplimiento.</p>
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
                        <option value="Todos">Todos</option>
                        <option value="Pendiente">Vigente / Pendiente</option>
                        <option value="Cumplida">Cumplida (Pagada)</option>
                        <option value="Rota">Rota (Incumplida)</option>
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
                                <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-200">{{ $promesa->cuenta->deudor->Nombre_Completo ?? 'Desconocido' }}</p>
                                        <p class="text-[10px] text-gray-500">CTA: {{ $promesa->ID_Cuenta }}</p>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-emerald-400 font-mono font-medium text-center">
                                        $ {{ number_format($promesa->Monto_Promesa ?? 0, 2) }}
                                    </td>
                                    
                                    <td class="px-6 py-4 text-gray-300">
                                        {{ isset($promesa->Fecha_Promesa) ? \Carbon\Carbon::parse($promesa->Fecha_Promesa)->format('d/m/Y') : 'N/D' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-400">{{ $promesa->gestor->Nombre ?? 'Sin Asignar' }}</td>
                                    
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
                                        @if(($promesa->Estatus_Promesa ?? '') != 'Cumplida')
                                            <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] uppercase font-bold py-1.5 px-3 rounded transition-colors">
                                                Confirmar Pago
                                            </button>
                                        @else
                                            <span class="text-gray-600 text-xs italic">Cerrada</span>
                                        @endif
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
</body>
</html>