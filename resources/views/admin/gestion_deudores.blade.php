<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Filtro y Asignación</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">

    <!-- BARRA LATERAL -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex">
        <div>
            <div class="p-6 border-b border-gray-800">
                <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>📊</span>
                    <span>Inicio (Dashboard)</span>
                </a>
                
                <!-- Gestión de Usuarios -->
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
        
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-medium text-gray-400">Filtro y Asignación</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            
            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Gestión de Cartera Vencida</h2>
                <p class="text-sm text-gray-500 mt-1">Filtra las cuentas sin asignar y delégalas a los abogados correspondientes.</p>
            </div>

            <!-- ALERTAS -->
            @if(session('success'))
                <div id="alerta-exito" class="bg-green-500/20 border border-green-500/50 text-green-400 p-4 rounded-lg text-sm font-semibold flex items-center space-x-3 transition-opacity duration-1000">
                    <span class="text-lg">✅</span> <span>{{ session('success') }}</span>
                </div>
                
                <script>
                    setTimeout(function() {
                        let alerta = document.getElementById('alerta-exito');
                        if (alerta) {
                            alerta.style.opacity = '0';
                            setTimeout(() => alerta.remove(), 1000);
                        }
                    }, 10000);
                </script>
            @endif

            @if($errors->any())
                <div class="bg-red-500/20 border border-red-500/50 text-red-400 p-4 rounded-lg text-sm font-semibold flex flex-col space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center space-x-3">
                            <span class="text-lg">❌</span> <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- PANEL DE FILTROS Y ORDENAMIENTO INDEPENDIENTE -->
            <form method="GET" action="{{ route('admin.delegacion') }}" class="bg-[#121212] border border-gray-800 rounded-xl p-5 flex flex-col lg:flex-row gap-4 items-end mb-6">
                <div class="w-full lg:w-1/5">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Banco / Cliente</label>
                    <select name="banco" class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                        <option value="Todos" {{ ($filtros['banco'] ?? '') == 'Todos' ? 'selected' : '' }}>Todos los bancos</option>
                        <option value="Banorte" {{ ($filtros['banco'] ?? '') == 'Banorte' ? 'selected' : '' }}>Banorte</option>
                        <option value="BBVA" {{ ($filtros['banco'] ?? '') == 'BBVA' ? 'selected' : '' }}>BBVA</option>
                        <option value="Santander" {{ ($filtros['banco'] ?? '') == 'Santander' ? 'selected' : '' }}>Santander</option>
                    </select>
                </div>
                <div class="w-full lg:w-1/5">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Estado</label>
                    <select name="estado" class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                        <option value="Sin Asignar" {{ ($filtros['estado'] ?? '') == 'Sin Asignar' ? 'selected' : '' }}>Sin Asignar</option>
                        <option value="Asignado" {{ ($filtros['estado'] ?? '') == 'Asignado' ? 'selected' : '' }}>Asignado</option>
                    </select>
                </div>
                <div class="w-full lg:w-1/5">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Alfabético</label>
                    <select name="orden_nombre" class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                        <option value="">Por defecto</option>
                        <option value="az" {{ ($filtros['orden_nombre'] ?? '') == 'az' ? 'selected' : '' }}>Nombre: A - Z</option>
                        <option value="za" {{ ($filtros['orden_nombre'] ?? '') == 'za' ? 'selected' : '' }}>Nombre: Z - A</option>
                    </select>
                </div>
                <div class="w-full lg:w-1/5">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Por Deuda</label>
                    <select name="orden_monto" class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                        <option value="">Por defecto</option>
                        <option value="menor_mayor" {{ ($filtros['orden_monto'] ?? '') == 'menor_mayor' ? 'selected' : '' }}>Menor a Mayor</option>
                        <option value="mayor_menor" {{ ($filtros['orden_monto'] ?? '') == 'mayor_menor' ? 'selected' : '' }}>Mayor a Menor</option>
                    </select>
                </div>
                <div class="w-full lg:w-auto">
                    <button type="submit" class="w-full lg:w-auto bg-[#1a2234] hover:bg-[#232e46] text-blue-400 border border-blue-900/50 font-medium rounded-lg text-sm px-6 py-2.5 flex items-center justify-center space-x-2 transition-all">
                        <span>🔍</span> <span>Filtrar</span>
                    </button>
                </div>
            </form>

            <!-- INICIO DEL FORMULARIO PRINCIPAL PARA ASIGNACIÓN -->
            <form action="{{ route('admin.delegacion.asignar') }}" method="POST">
                @csrf
                
                <!-- TABLA -->
                <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden mb-6">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                            <tr>
                                <th scope="col" class="p-4 w-4">
                                    <input type="checkbox" id="selectAll" class="w-4 h-4 rounded bg-black border-gray-700 focus:ring-blue-600 focus:ring-2 accent-blue-600">
                                </th>
                                <th scope="col" class="px-6 py-4">ID Cta</th>
                                <th scope="col" class="px-6 py-4">Nombre Completo</th>
                                <th scope="col" class="px-6 py-4">Deuda Total</th>
                                <th scope="col" class="px-6 py-4">Banco</th>
                                <th scope="col" class="px-6 py-4">Abogado Actual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cuentas as $cuenta)
                                <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors">
                                    <td class="p-4">
                                        <input type="checkbox" name="cuentas[]" value="{{ $cuenta->ID_Cuenta }}" class="cuenta-checkbox w-4 h-4 rounded bg-black border-gray-700 focus:ring-blue-600 focus:ring-2 accent-blue-600">
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 font-mono">{{ $cuenta->ID_Cuenta }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-200">{{ $cuenta->Nombre_Completo }}</td>
                                    <td class="px-6 py-4 text-red-500 font-mono font-medium">$ {{ number_format($cuenta->Saldo_Actual ?? 0, 2) }}</td>
                                    <td class="px-6 py-4 text-gray-400">{{ $cuenta->Banco_Origen ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">
                                        @if($cuenta->ID_Usuario_Asignado)
                                            <span class="bg-green-900/20 text-green-500 text-[10px] font-bold px-2.5 py-1 rounded border border-green-700/30 uppercase">
                                                {{ $cuenta->Nombre_Abogado }}
                                            </span>
                                        @else
                                            <span class="bg-yellow-900/20 text-yellow-500 text-[10px] font-bold px-2.5 py-1 rounded border border-yellow-700/30">
                                                SIN ASIGNAR
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        No se encontraron cuentas con los filtros seleccionados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PANEL DE DELEGACIÓN -->
                <div class="bg-[#121212] border border-gray-800 rounded-xl p-5 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-gray-800/50 rounded-lg">
                            <span>👨‍💼</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Delegar Cuentas Seleccionadas</h3>
                            <p class="text-xs text-blue-400 mt-0.5"><span id="contador-seleccionados" class="font-bold">0</span> cuentas seleccionadas</p>
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:flex-row w-full md:w-auto items-center gap-4">
                        <select name="abogado_id" required class="w-full md:w-64 bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                            <option value="" disabled selected>Selecciona un Abogado Titular...</option>
                            @foreach($abogados as $abogado)
                                <option value="{{ $abogado->ID_Usuario }}">{{ $abogado->Nombre }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-6 py-2.5 transition-all shadow-[0_0_15px_rgba(37,99,235,0.2)]">
                            Asignar Cartera
                        </button>
                    </div>
                </div>
            </form>
            <!-- FIN DEL FORMULARIO -->

        </div>
    </main>

    <!-- Script para los checkboxes -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.cuenta-checkbox');
            const contadorSpan = document.getElementById('contador-seleccionados');

            const actualizarContador = () => {
                const seleccionados = document.querySelectorAll('.cuenta-checkbox:checked').length;
                contadorSpan.textContent = seleccionados;
            };

            if(selectAll) {
                selectAll.addEventListener('change', (e) => {
                    checkboxes.forEach(cb => cb.checked = e.target.checked);
                    actualizarContador();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', actualizarContador);
            });
        });
    </script>
</body>
</html>