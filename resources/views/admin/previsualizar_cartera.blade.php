<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Previsualizar Cartera</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">

    <!-- Menú Lateral -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex">
        <div>
           <div class="p-6 border-b border-gray-800 flex items-center gap-3">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Solvenza" style="width: 50px; height: auto;">
                <div>
                    <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
                </div>
            </div>
           <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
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
                
                <!-- ACTIVO: PROMESAS DE PAGO -->
                <a href="{{ route('admin.promesas') }}" class="flex items-center space-x-3 text-white bg-[#1a1a1a] shadow-sm border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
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

    <!-- Contenido Principal -->
    <main class="flex-1 flex flex-col min-h-screen overflow-hidden">
        
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center shrink-0">
            <div class="flex items-center space-x-2">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-semibold text-gray-400 hidden sm:block">Previsualización de Datos</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <!-- Área de la tabla con scroll -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-7xl mx-auto">
                
                <div class="mb-6 flex justify-between items-end">
                    <div>
                        <h2 class="text-2xl font-bold text-white tracking-wide">Inspección de Cartera</h2>
                        <p class="text-xs text-gray-500 mt-1">Revisa que las columnas coincidan antes de insertar en la Base de Datos.</p>
                    </div>
                    
                    <a href="{{ route('admin.importar') }}" class="text-sm text-red-400 hover:text-red-300 underline underline-offset-4 transition-colors">
                        Cancelar y subir otro archivo
                    </a>
                </div>

                <!-- Contenedor de la Tabla -->
                <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden shadow-2xl mb-8">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm whitespace-nowrap">
                            <thead>
                                <tr class="bg-[#1a1a1a] border-b border-gray-700 text-gray-300">
                                    @if(count($datosMuestra) > 0)
                                        <th class="p-4 font-semibold text-xs uppercase tracking-wider">Fila</th>
                                        
                                        @foreach(array_keys($datosMuestra[0]) as $encabezado)
                                            <th class="p-4 font-semibold text-xs uppercase tracking-wider">
                                                {{ str_replace('_', ' ', $encabezado) }}
                                            </th>
                                        @endforeach
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($datosMuestra as $indice => $fila)
                                    <tr class="hover:bg-[#1a1a1a]/50 transition-colors">
                                        <td class="p-4 text-gray-500 font-mono">{{ $indice + 1 }}</td>
                                        
                                        @foreach($fila as $celda)
                                            <td class="p-4 text-gray-400">{{ $celda ?? '-' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- FORMULARIO FINAL (Aquí está la magia) -->
                <div class="flex justify-end bg-[#121212] p-6 rounded-xl border border-gray-800">
                    <form action="{{ route('admin.importar.procesar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ruta_archivo" value="{{ $rutaArchivoTemporal }}">
                        
                        <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-8 py-3 rounded-lg font-bold shadow-lg transition-all duration-300 flex items-center space-x-2 cursor-pointer">
                            <span>💾</span>
                            <span>Confirmar y Guardar en Base de Datos</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>

</body>
</html>