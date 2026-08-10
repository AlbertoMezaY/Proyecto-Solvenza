<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Delegación de Carteras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex relative pb-24">

    <!-- BARRA LATERAL -->
    <aside class="w-64 bg-[#121212] border-r border-gray-800 flex flex-col justify-between hidden md:flex fixed h-full z-10">
        <div>
          <div class="p-6 border-b border-gray-800 flex items-center gap-3">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Solvenza" style="width: 50px; height: auto;">
                <div>
                    <h2 class="text-xl font-bold tracking-widest text-white">SOLVENZA</h2>
                    <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-1">Módulo Administrativo</p>
                </div>
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>📊</span>
                    <span>Inicio (Dashboard)</span>
                </a>
                
                <a href="{{ route('admin.usuarios') ?? '#' }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👤</span>
                    <span>Gestión de Usuarios</span>
                </a>

                <a href="{{ route('admin.gestion_deudores') }}" class="flex items-center space-x-3 {{ request()->routeIs('admin.gestion_deudores') ? 'text-white bg-[#1a1a1a] shadow-sm' : 'text-gray-400 hover:text-white hover:bg-[#1a1a1a]' }} border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👥</span>
                    <span>Gestión de Deudores</span>
                </a>

                <a href="{{ route('admin.delegacion') }}" class="flex items-center space-x-3 {{ request()->routeIs('admin.delegacion') ? 'text-white bg-[#1a1a1a] shadow-sm' : 'text-gray-400 hover:text-white hover:bg-[#1a1a1a]' }} border border-transparent px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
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
        <!-- INICIO DE LA SECCIÓN DE USUARIO Y CERRAR SESIÓN -->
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
                    <span>🚪</span>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
        <!-- FIN DE LA SECCIÓN DE USUARIO Y CERRAR SESIÓN -->
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto ml-64">
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-medium text-gray-400">Directorio General</h1>
            </div>
            
            @if(session('success'))
                <div class="bg-emerald-900/50 border border-emerald-500 text-emerald-400 px-4 py-2 rounded text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-900/50 border border-red-500 text-red-400 px-4 py-2 rounded text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Delegación de Carteras</h2>
                <p class="text-sm text-gray-500 mt-1">Selecciona las cuentas y asígnalas a los abogados correspondientes.</p>
            </div>

            <!-- PANEL DE FILTROS DELEGACIÓN (Actualizado según instrucciones) -->
            <form method="GET" action="{{ route('admin.delegacion') }}" class="bg-[#121212] p-5 rounded-xl border border-gray-800 flex flex-wrap gap-4 items-end w-full">
                
                <!-- GRUPO IZQUIERDO: Banco + Botón Buscar + Botón Limpiar -->
                <div class="flex flex-wrap items-end gap-4">
                    <div class="w-48">
                        <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">BANCO</label>
                        <select name="banco" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600 h-[38px]">
                            <option value="Todos" {{ ($filtros['banco'] ?? 'Todos') == 'Todos' ? 'selected' : '' }}>Todos</option>
                            @if(isset($bancos))
                                @foreach($bancos as $banco_db)
                                    <option value="{{ $banco_db }}" {{ ($filtros['banco'] ?? '') == $banco_db ? 'selected' : '' }}>{{ $banco_db }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors flex items-center justify-center gap-2 h-[38px]">
                        🔍 Buscar
                    </button>

                    @if((isset($filtros['banco']) && $filtros['banco'] != 'Todos') || !empty($filtros['ordenar_por']))
                        <a href="{{ route('admin.delegacion') }}" class="text-xs text-gray-500 hover:text-white transition-colors h-[38px] flex items-center">Limpiar</a>
                    @endif
                </div>
                
                <!-- GRUPO DERECHO: Ordenar Por (Enviado al extremo) -->
                <div class="w-48 ml-auto">
                    <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">ORDENAR POR</label>
                    <select name="ordenar_por" id="ordenar_por_select" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600 h-[38px]">
                        <option value="">Por Defecto</option>
                        <option value="az" {{ ($filtros['ordenar_por'] ?? '') == 'az' ? 'selected' : '' }}>Nombre: A - Z</option>
                        <option value="za" {{ ($filtros['ordenar_por'] ?? '') == 'za' ? 'selected' : '' }}>Nombre: Z - A</option>
                        <option value="mayor_menor" {{ ($filtros['ordenar_por'] ?? '') == 'mayor_menor' ? 'selected' : '' }}>Deuda: Mayor a Menor</option>
                        <option value="menor_mayor" {{ ($filtros['ordenar_por'] ?? '') == 'menor_mayor' ? 'selected' : '' }}>Deuda: Menor a Mayor</option>
                    </select>
                </div>

            </form>

            <!-- FORMULARIO PARA ASIGNAR -->
            <form id="form-asignacion" method="POST" action="{{ route('admin.delegacion.asignar') }}">
                @csrf
                <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden mb-8">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                            <tr>
                                <th scope="col" class="px-6 py-4 w-12">
                                    <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-gray-600 bg-gray-700 text-blue-600 focus:ring-blue-500">
                                </th>
                                <th scope="col" class="px-6 py-4">ID Cta</th>
                                <th scope="col" class="px-6 py-4">Nombre Completo</th>
                                <th scope="col" class="px-6 py-4">Deuda Total</th>
                                <th scope="col" class="px-6 py-4">Quita Máxima</th>
                                <th scope="col" class="px-6 py-4">Quita Mínima</th>
                                <th scope="col" class="px-6 py-4">Banco</th>
                                <!-- COLUMNA ACTUALIZADA A FECHA DE CARGA -->
                                <th scope="col" class="px-6 py-4">Fecha de Carga</th>
                            </tr>
                        </thead>
                        <tbody>
                                @forelse($cuentas as $cuenta)
                                    @php
                                        // 1. Usamos la suma calculada. Si por alguna razón da 0, usamos el Saldo_Actual como respaldo.
                                        $deuda = $cuenta->Deuda_Total_Calculada > 0 ? $cuenta->Deuda_Total_Calculada : ($cuenta->Saldo_Actual ?? 0);
                                        
                                        // 2. Extraemos directamente los montos calculados desde el controlador
                                        $minimoCobrar = $cuenta->Monto_Minimo_Cobrar ?? 0;
                                        $maximoCobrar = $cuenta->Monto_Maximo_Cobrar ?? 0;
                                    @endphp
                                    
                                    <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors cursor-pointer" onclick="document.getElementById('check_{{ $cuenta->ID_Cuenta }}').click()">
                                        <td class="px-6 py-4" onclick="event.stopPropagation()">
                                            <input type="checkbox" name="cuentas[]" value="{{ $cuenta->ID_Cuenta }}" id="check_{{ $cuenta->ID_Cuenta }}" class="cuenta-checkbox w-4 h-4 rounded border-gray-600 bg-gray-700 text-blue-600 focus:ring-blue-500">
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 font-mono">{{ $cuenta->ID_Cuenta }}</td>
                                        <td class="px-6 py-4 font-medium text-gray-200">{{ $cuenta->Nombre_Completo ?? 'Sin Nombre' }}</td>
                                        
                                        <td class="px-6 py-4 text-red-500 font-mono font-medium">$ {{ number_format($deuda, 2) }}</td>
                                        
                                        <!-- AQUÍ SEPARAMOS E INVERTIMOS: PRIMERO LA MÁXIMA -->
                                        <td class="px-6 py-4 text-emerald-400 font-mono font-medium">
                                            @if($maximoCobrar > 0)
                                                $ {{ number_format($maximoCobrar, 2) }}
                                            @else
                                                <span class="text-gray-500 text-xs">N/A</span>
                                            @endif
                                        </td>
                                        
                                        <!-- SEGUNDO LA MÍNIMA -->
                                        <td class="px-6 py-4 text-emerald-400 font-mono font-medium">
                                            @if($minimoCobrar > 0)
                                                $ {{ number_format($minimoCobrar, 2) }}
                                            @else
                                                <span class="text-gray-500 text-xs">N/A</span>
                                            @endif
                                        </td>
                                        
                                        <td class="px-6 py-4 text-gray-400">{{ $cuenta->Banco_Origen ?? 'N/A' }}</td>

                                        <!-- DATO ACTUALIZADO MOSTRANDO LA FECHA DE CREACIÓN -->
                                        <td class="px-6 py-4">
                                            <span class="text-gray-300 text-sm font-medium">
                                                {{ isset($cuenta->created_at) ? \Carbon\Carbon::parse($cuenta->created_at)->format('d/m/Y H:i') : 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-400">No hay deudores para asignar en este momento.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PANEL INFERIOR FIJO PARA ASIGNAR -->
                <div class="fixed bottom-0 left-64 right-0 bg-[#0a0a0a] border-t border-gray-800 p-4 shadow-2xl flex items-center justify-between z-20">
                    <div class="flex items-center gap-4">
                        <span class="text-gray-400 text-sm font-medium">Asignar seleccionados a:</span>
                        <select name="abogado_id" required class="bg-[#121212] text-white border border-gray-700 rounded-lg p-2 text-sm w-64 focus:ring-blue-600 focus:border-blue-600">
                            <option value="">-- Seleccionar Abogado --</option>
                            @if(isset($abogados))
                                @foreach($abogados as $abogado)
                                    <option value="{{ $abogado->ID_Usuario }}">{{ $abogado->Nombre }}</option>
                                @endforeach
                            @endif
                        </select>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold tracking-wide transition-colors shadow-lg">
                            Asignar Cuentas a este Abogado
                        </button>
                    </div>
                    
                    <!-- NUEVO BOTÓN DE ASIGNACIÓN ALEATORIA -->
                    <!-- NOTA: El atributo "formnovalidate" es importante para que el navegador no te exija seleccionar un abogado del Select de a lado al usar esta función -->
                    <button type="submit" formaction="{{ route('admin.delegacion.asignarAleatorio') }}" formnovalidate class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-lg text-sm font-bold tracking-wide transition-colors shadow-lg flex items-center gap-2">
                        🎲 Asignación Aleatoria Automática
                    </button>
                </div>
            </form>
            
            <div class="mt-6 w-full pb-8">
                @if($cuentas instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $cuentas->appends(request()->query())->links() }}
                @endif
            </div>

        </div>
    </main>

    <script>
        document.getElementById('selectAll').addEventListener('change', function() {
            let checkboxes = document.querySelectorAll('.cuenta-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Script para el filtro automático de Ordenar Por
        document.addEventListener('DOMContentLoaded', function() {
            const ordenarPorSelect = document.getElementById('ordenar_por_select'); 
            if (ordenarPorSelect) {
                ordenarPorSelect.addEventListener('change', function() {
                    this.closest('form').submit(); 
                });
            }
        });
    </script>
</body>
</html>