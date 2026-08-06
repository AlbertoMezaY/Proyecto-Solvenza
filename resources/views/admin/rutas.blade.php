<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Rutas de Campo</title>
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

                <a href="{{ route('admin.promesas') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🤝</span> <span>Promesas de Pago</span>
                </a>

                <!-- ACTIVO: RUTAS DE CAMPO -->
                <a href="{{ route('admin.rutas') }}" class="flex items-center space-x-3 text-white bg-[#1a1a1a] shadow-sm border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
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
                <h1 class="text-sm font-medium text-gray-400">Control Operativo</h1>
            </div>
            
            @if(session('success'))
                <div class="bg-emerald-900/50 border border-emerald-500 text-emerald-400 px-4 py-2 rounded text-sm font-medium flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            <div class="flex justify-between items-end">
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-wide">Rutas de Campo</h2>
                    <p class="text-sm text-gray-500 mt-1">Planifica y monitorea las visitas a domicilio de los gestores.</p>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-5 py-2.5 transition-all shadow-[0_0_15px_rgba(37,99,235,0.2)] flex items-center space-x-2">
                    <span>+</span> <span>Nueva Ruta</span>
                </button>
            </div>

            <!-- FILTROS -->
            <form action="{{ url()->current() }}" method="GET" class="mb-6 bg-[#121212] p-5 rounded-xl border border-gray-800 flex flex-wrap gap-4 items-end">
                
                <div class="w-48">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Fecha Programada</label>
                    <input type="date" name="fecha" value="{{ $filtros['fecha'] ?? '' }}" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600" style="color-scheme: dark;">
                </div>

                <div class="w-48">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Gestor Asignado</label>
                    <select name="gestor" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                        <option value="Todos">Todos los gestores</option>
                        @if(isset($gestores))
                            @foreach($gestores as $gestor)
                                <option value="{{ $gestor->ID_Usuario }}" {{ ($filtros['gestor'] ?? '') == $gestor->ID_Usuario ? 'selected' : '' }}>{{ $gestor->Nombre }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="w-48">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Estado de Ruta</label>
                    <select name="estado" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                        <option value="Todas">Todas</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="En Curso">En Curso</option>
                        <option value="Completada">Completada</option>
                    </select>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg flex items-center transition-colors">
                        Buscar
                    </button>
                    <a href="{{ url()->current() }}" class="text-sm text-gray-400 hover:text-white transition-colors cursor-pointer">Limpiar</a>
                </div>
            </form>

            <!-- TABLA DE RUTAS -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden shadow-lg">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-4">ID Ruta</th>
                            <th scope="col" class="px-6 py-4">Gestor Asignado</th>
                            <th scope="col" class="px-6 py-4">Zona / Colonia Principal</th>
                            <th scope="col" class="px-6 py-4 text-center">Cuentas a Visitar</th>
                            <th scope="col" class="px-6 py-4">Fecha Programada</th>
                            <th scope="col" class="px-6 py-4">Estado</th>
                            <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($rutas) && count($rutas) > 0)
                            @foreach($rutas as $ruta)
                                <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors">
                                    <td class="px-6 py-4 font-mono text-gray-300">#RT-{{ $ruta->ID_Ruta ?? '000' }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-200">{{ $ruta->gestor->Nombre ?? 'Sin Asignar' }}</td>
                                    <td class="px-6 py-4 text-gray-400">{{ $ruta->Zona ?? 'Zona no especificada' }}</td>
                                    <td class="px-6 py-4 text-center font-mono">{{ $ruta->cuentas_count ?? 0 }}</td>
                                    <td class="px-6 py-4">
                                        {{ isset($ruta->Fecha_Programada) ? \Carbon\Carbon::parse($ruta->Fecha_Programada)->format('d/m/Y') : 'N/D' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if(($ruta->Estado ?? '') == 'Completada')
                                            <span class="bg-emerald-900/30 text-emerald-400 text-xs px-2.5 py-1 rounded border border-emerald-800/50">Completada</span>
                                        @elseif(($ruta->Estado ?? '') == 'En Curso')
                                            <span class="bg-blue-900/30 text-blue-400 text-xs px-2.5 py-1 rounded border border-blue-800/50">En Curso</span>
                                        @else
                                            <span class="bg-amber-900/30 text-amber-400 text-xs px-2.5 py-1 rounded border border-amber-800/50">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <button class="bg-gray-800 hover:bg-gray-700 text-white text-xs font-bold py-1.5 px-3 rounded border border-gray-600 transition-colors">Ver Mapa</button>
                                        <button class="text-gray-400 hover:text-white transition-colors ml-2" title="Imprimir Hoja de Ruta">🖨️</button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">No hay rutas programadas con los filtros seleccionados.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 w-full pb-8">
                @if(isset($rutas) && $rutas instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $rutas->appends(request()->query())->links() }}
                @endif
            </div>

        </div>
    </main>
</body>
</html>