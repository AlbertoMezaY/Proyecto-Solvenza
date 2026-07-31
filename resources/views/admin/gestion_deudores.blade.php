<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Filtro y Asignación</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">

    <!-- BARRA LATERAL (SIDEBAR) -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex">
        <div>
            <div class="p-6 border-b border-gray-800">
                <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
            </div>

            <nav class="p-4 space-y-2">
                <!-- INICIO (Inactivo) -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>📊</span>
                    <span>Inicio (Dashboard)</span>
                </a>
                
                <!-- GESTIÓN DE DEUDORES (Inactivo) -->
                <a href="{{ route('admin.gestion_deudores') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👥</span>
                    <span>Gestión de Deudores</span>
                </a>

                <!-- DELEGACIÓN DE CARTERAS (ACTIVO - Fondo Blanco) -->
                <a href="{{ route('admin.delegacion') }}" class="flex items-center space-x-3 bg-white text-black px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 shadow-md">
                    <span>⚖️</span>
                    <span>Delegación de Carteras</span>
                </a>
                
                <!-- CUENTAS Y SALDOS (Inactivo) -->
                <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>💳</span>
                    <span>Cuentas y Saldos</span>
                </a>
                
                <!-- RUTAS DE CAMPO (Inactivo) -->
                <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🗺️</span>
                    <span>Rutas de Campo</span>
                </a>
                
                <!-- IMPORTAR CARTERA (Inactivo) -->
                <a href="{{ route('admin.importar') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent hover:border-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 mt-4">
                    <span>📤</span>
                    <span>Importar Cartera</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-gray-800 space-y-3">
            <div class="flex items-center space-x-3 px-2">
                <div class="w-8 h-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center font-bold text-white uppercase text-xs">
                    {{ substr(Auth::user()->Nombre ?? 'AD', 0, 2) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->Nombre ?? 'Administrador' }}</p>
                    <p class="text-[10px] text-gray-500 truncate">{{ Auth::user()->rol->Nombre_Rol ?? 'Administrador General' }}</p>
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

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        
        <!-- HEADER -->
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-medium text-gray-400">Filtro y Asignación</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <!-- ÁREA DE TRABAJO -->
        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            
            <!-- TÍTULO DE SECCIÓN -->
            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Gestión de Cartera Vencida</h2>
                <p class="text-sm text-gray-500 mt-1">Filtra las cuentas sin asignar y delégalas a los abogados correspondientes.</p>
            </div>

            <!-- PANEL DE FILTROS -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl p-5 flex flex-col md:flex-row gap-4 items-end">
                <div class="w-full md:w-1/3">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Banco / Cliente</label>
                    <select class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                        <option>Todos los bancos</option>
                        <option>Banorte</option>
                        <option>BBVA</option>
                    </select>
                </div>
                <div class="w-full md:w-1/3">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Estado de Asignación</label>
                    <select class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                        <option>Sin Asignar</option>
                        <option>Asignado</option>
                    </select>
                </div>
                <div class="w-full md:w-auto">
                    <button class="w-full md:w-auto bg-[#1a2234] hover:bg-[#232e46] text-blue-400 border border-blue-900/50 font-medium rounded-lg text-sm px-6 py-2.5 flex items-center justify-center space-x-2 transition-all">
                        <span>🔍</span>
                        <span>Filtrar</span>
                    </button>
                </div>
            </div>

            <!-- TABLA DE RESULTADOS -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="p-4 w-4">
                                <input type="checkbox" class="w-4 h-4 rounded bg-black border-gray-700 focus:ring-blue-600 focus:ring-2 accent-blue-600">
                            </th>
                            <th scope="col" class="px-6 py-4">ID</th>
                            <th scope="col" class="px-6 py-4">Nombre Completo</th>
                            <th scope="col" class="px-6 py-4">Deuda Total</th>
                            <th scope="col" class="px-6 py-4">Banco</th>
                            <th scope="col" class="px-6 py-4">Abogado Actual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Fila 1 Hardcoded -->
                        <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors">
                            <td class="p-4">
                                <input type="checkbox" class="w-4 h-4 rounded bg-black border-gray-700 focus:ring-blue-600 focus:ring-2 accent-blue-600">
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-mono">1</td>
                            <td class="px-6 py-4 font-medium text-gray-200">Fernando Orozco Chavez</td>
                            <td class="px-6 py-4 text-red-500 font-mono font-medium">$ 15,400.00</td>
                            <td class="px-6 py-4 text-gray-400">Banorte</td>
                            <td class="px-6 py-4">
                                <span class="bg-yellow-900/20 text-yellow-500 text-[10px] font-bold px-2.5 py-1 rounded border border-yellow-700/30">SIN ASIGNAR</span>
                            </td>
                        </tr>
                        <!-- Fila 2 Hardcoded -->
                        <tr class="hover:bg-[#1a1a1a] transition-colors">
                            <td class="p-4">
                                <input type="checkbox" class="w-4 h-4 rounded bg-black border-gray-700 focus:ring-blue-600 focus:ring-2 accent-blue-600">
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-mono">2</td>
                            <td class="px-6 py-4 font-medium text-gray-200">Mireya Castillo Acosta</td>
                            <td class="px-6 py-4 text-red-500 font-mono font-medium">$ 8,250.00</td>
                            <td class="px-6 py-4 text-gray-400">BBVA</td>
                            <td class="px-6 py-4">
                                <span class="bg-yellow-900/20 text-yellow-500 text-[10px] font-bold px-2.5 py-1 rounded border border-yellow-700/30">SIN ASIGNAR</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PANEL DE DELEGACIÓN MASIVA -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gray-800/50 rounded-lg">
                        <span>👨‍💼</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Delegar Cuentas Seleccionadas</h3>
                        <p class="text-xs text-blue-400 mt-0.5"><span class="font-bold">0</span> deudores seleccionados</p>
                    </div>
                </div>
                
                <div class="flex flex-col md:flex-row w-full md:w-auto items-center gap-4">
                 <select name="abogado_id" class="w-full md:w-64 bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                     <option value="" disabled selected>Selecciona un Abogado Titular...</option>
                     <!-- Ciclo dinámico de Laravel -->
                     @foreach($abogados as $abogado)
                         <option value="{{ $abogado->ID_Usuario }}">{{ $abogado->Nombre }}</option>
                     @endforeach
                </select>
                    <button class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-6 py-2.5 transition-all shadow-[0_0_15px_rgba(37,99,235,0.2)]">
                        Asignar Cartera
                    </button>
                </div>
            </div>

        </div>
    </main>

</body>
</html>