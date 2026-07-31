<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">

    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex">
        <div>
            <div class="p-6 border-b border-gray-800">
                <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 bg-white text-black px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>📊</span>
                    <span>Inicio (Dashboard)</span>
                </a>
                
                <!-- NUEVO BOTÓN: Gestión de Usuarios -->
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
                
                <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>💳</span>
                    <span>Cuentas y Saldos</span>
                </a>
                
                <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>🗺️</span>
                    <span>Rutas de Campo</span>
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
                    {{ substr(Auth::user()->Nombre, 0, 2) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->Nombre }}</p>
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
        
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-semibold text-gray-400 hidden sm:block">Panel de Control General</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <div class="p-8 space-y-8 max-w-7xl w-full mx-auto">
            
            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Bienvenido de nuevo, {{ Auth::user()->Nombre }}</h2>
                <p class="text-xs text-gray-500 mt-1">Aquí está el resumen operativo de las carteras de cobranza para hoy.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total de Cuentas</p>
                    <h3 class="text-2xl font-bold text-white mt-2 font-mono">{{ number_format($totalCuentas ?? 0) }}</h3>
                    <span class="text-[10px] text-gray-600">Registradas en el sistema</span>
                </div>
                
                <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Monto Total en Mora</p>
                    <h3 class="text-2xl font-bold text-white mt-2 font-mono">${{ number_format($montoTotalMora ?? 0, 2) }}</h3>
                    <span class="text-[10px] text-red-500/80">Por recuperar</span>
                </div>

                <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Promesas de Pago Hoy</p>
                    <h3 class="text-2xl font-bold text-white mt-2 font-mono">0</h3>
                    <span class="text-[10px] text-gray-600">Vencen en las próximas 24hrs</span>
                </div>
                <div class="bg-[#121212] border border-gray-800 p-6 rounded-xl hover:border-gray-700 transition-all duration-300">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Gestores en Campo</p>
                    <h3 class="text-2xl font-bold text-white mt-2 font-mono">0</h3>
                    <span class="text-[10px] text-emerald-500/80">Rutas activas hoy</span>
                </div>
            </div>

            <div class="bg-[#121212] border border-gray-800 rounded-xl p-8 text-center text-gray-600 py-16">
                <span class="text-3xl">🗂️</span>
                <p class="mt-4 text-sm font-medium text-gray-400">No hay gestiones recientes en cola</p>
                <p class="text-xs text-gray-600 max-w-sm mx-auto mt-1">Cuando los gestores registren llamadas o visitas en campo, los flujos aparecerán reflejados en tiempo real aquí.</p>
            </div>

        </div>
    </main>

</body>
</html>