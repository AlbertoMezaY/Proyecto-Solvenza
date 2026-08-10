<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Solvenza - Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">



    <!-- BARRA LATERAL -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex">
        <div>
            <div class="p-6 border-b border-gray-800 flex items-center gap-3">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Solvenza" style="width: 50px; height: auto;">
                <div>
                    <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Abogado</p>
                </div>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('abogado.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('abogado.dashboard') ? 'bg-white text-black' : 'text-gray-400 hover:text-white hover:bg-[#1a1a1a]' }}">
                    <span>📊</span>
                    <span>Inicio (Dashboard)</span>
                </a>
                <a href="{{ route('abogado.deudores') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('abogado.deudores') ? 'bg-white text-black' : 'text-gray-400 hover:text-white hover:bg-[#1a1a1a]' }}">
                    <span>👥</span>
                    <span>Gestión de Deudores</span>
                </a>
                <!-- Enlace modificado a Promesas de Pago -->
                <a href="{{ route('abogado.promesas') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('abogado.promesas') ? 'bg-white text-black' : 'text-gray-400 hover:text-white hover:bg-[#1a1a1a]' }}">
                    <span>🤝</span>
                    <span>Promesas de Pago</span>
                </a>
                <a href="{{ route('abogado.rutas') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('abogado.rutas') ? 'bg-white text-black' : 'text-gray-400 hover:text-white hover:bg-[#1a1a1a]' }}">
                    <span>🗺️</span>
                    <span>Rutas de Campo</span>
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
                    <p class="text-[10px] text-gray-500 truncate">{{ Auth::user()->rol->Nombre_Rol ?? 'Abogado' }}</p>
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

    <!-- ÁREA PRINCIPAL -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        
        <!-- CABECERA -->
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-semibold text-gray-400 hidden sm:block">Panel de Control General</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <!-- CONTENIDO DINÁMICO -->
        <div class="p-8 space-y-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </div>
    </main>

</body>
</html>