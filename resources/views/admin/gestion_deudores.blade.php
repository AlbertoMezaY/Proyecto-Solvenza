<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Gestión de Deudores</title>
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
                <div class="bg-emerald-900/50 border border-emerald-500 text-emerald-400 px-4 py-2 rounded text-sm font-medium flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-wide">Gestión de Deudores</h2>
                <p class="text-sm text-gray-500 mt-1">Administra y consulta las cuentas asignadas de toda la cartera.</p>
            </div>

            <!-- SECCIÓN DE FILTROS ALINEADOS -->
            <form action="{{ url()->current() }}" method="GET" class="mb-6">
                <div class="flex flex-wrap items-end gap-4">
                    
                    <!-- Filtro: Deudor -->
                    <div class="w-48">
                        <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Deudor</label>
                        <input type="text" name="nombre" value="{{ $filtros['nombre'] ?? '' }}" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600" placeholder="Nombre...">
                    </div>

                    <!-- Filtro: Banco -->
                    <div class="w-48">
                        <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Banco</label>
                        <select name="banco" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                            <option value="Todos" {{ ($filtros['banco'] ?? 'Todos') == 'Todos' ? 'selected' : '' }}>Todos</option>
                            @if(isset($bancos))
                                @foreach($bancos as $banco)
                                    <option value="{{ $banco }}" {{ ($filtros['banco'] ?? '') == $banco ? 'selected' : '' }}>{{ $banco }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Filtro: Estatus Real -->
                    <div class="w-48">
                        <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Estatus Real</label>
                        <select name="estatus" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                            <option value="Todos" {{ ($filtros['estatus'] ?? 'Todos') == 'Todos' ? 'selected' : '' }}>Todos</option>
                            @if(isset($estatusList))
                                @foreach($estatusList as $estatus)
                                    <option value="{{ $estatus->ID_Estatus }}" {{ ($filtros['estatus'] ?? '') == $estatus->ID_Estatus ? 'selected' : '' }}>
                                        {{ $estatus->Nombre_Estatus }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Filtro: Usuario -->
                    <div class="w-48">
                        <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Usuario</label>
                        <select name="abogado" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                            <option value="Todos" {{ ($filtros['abogado'] ?? 'Todos') == 'Todos' ? 'selected' : '' }}>Todos</option>
                            @if(isset($abogados))
                                @foreach($abogados as $abogado)
                                    <option value="{{ $abogado->ID_Usuario }}" {{ ($filtros['abogado'] ?? '') == $abogado->ID_Usuario ? 'selected' : '' }}>
                                        {{ $abogado->Nombre }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Filtro: Ordenar Por -->
                    <div class="w-48">
                        <label class="text-xs font-bold text-gray-500 mb-2 block uppercase tracking-wider">Ordenar por</label>
                        <select name="ordenar_por" id="ordenar_por_select" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2 text-sm focus:ring-blue-600 focus:border-blue-600">
                            <option value="defecto" {{ ($filtros['ordenar_por'] ?? '') == 'defecto' ? 'selected' : '' }}>Por Defecto</option>
                            <option value="az" {{ ($filtros['ordenar_por'] ?? '') == 'az' ? 'selected' : '' }}>Nombre A - Z</option>
                            <option value="za" {{ ($filtros['ordenar_por'] ?? '') == 'za' ? 'selected' : '' }}>Nombre Z - A</option>
                            <option value="mayor_menor" {{ ($filtros['ordenar_por'] ?? '') == 'mayor_menor' ? 'selected' : '' }}>Deuda: Mayor a Menor</option>
                            <option value="menor_mayor" {{ ($filtros['ordenar_por'] ?? '') == 'menor_mayor' ? 'selected' : '' }}>Deuda: Menor a Mayor</option>
                        </select>
                    </div>

                    <!-- Botones Buscar y Limpiar -->
                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg flex items-center transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Buscar
                        </button>
                        <a href="{{ url()->current() }}" class="text-sm text-gray-400 hover:text-white transition-colors cursor-pointer">
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>

            <!-- TABLA ÚNICA DE DEUDORES -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden mb-8 shadow-lg">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nombre Completo</th>
                            <th scope="col" class="px-6 py-4 text-center">Deuda Total</th>
                            <th scope="col" class="px-6 py-4 text-center">Quita Máxima</th>
                            <th scope="col" class="px-6 py-4 text-center">Quita Mínima</th>
                            <th scope="col" class="px-6 py-4 text-center">Banco</th>
                            <th scope="col" class="px-6 py-4">Estado y Usuario</th>
                            <th scope="col" class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($cuentas))
                            @forelse($cuentas as $cuenta)
                                @php
                                    $deuda = $cuenta->Deuda_Total_Calculada > 0 ? $cuenta->Deuda_Total_Calculada : ($cuenta->Saldo_Actual ?? 0);
                                    $maximoCobrar = $cuenta->quita_maxima_calculada ?? 0;
                                    $minimoCobrar = $cuenta->quita_minima_calculada ?? 0;
                                @endphp
                                <!-- FILA CLIQUEABLE -->
                                <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors cursor-pointer" onclick="abrirModalInfo({{ $cuenta->ID_Cuenta }})">
                                    <td class="px-6 py-4 font-medium text-gray-200">{{ $cuenta->deudor->Nombre_Completo ?? 'Sin Nombre' }}</td>
                                    
                                    <td class="px-6 py-4 text-red-500 font-mono font-medium text-center">$ {{ number_format($deuda, 2) }}</td>
                                    
                                    <td class="px-6 py-4 text-emerald-400 font-mono font-medium text-center">
                                        @if($maximoCobrar > 0)
                                            $ {{ number_format($maximoCobrar, 2) }}
                                        @else
                                            <span class="text-gray-500 text-xs">N/A</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 text-emerald-400 font-mono font-medium text-center">
                                        @if($minimoCobrar > 0)
                                            $ {{ number_format($minimoCobrar, 2) }}
                                        @else
                                            <span class="text-gray-500 text-xs">N/A</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-gray-400 text-center">{{ $cuenta->Banco_Origen ?? 'N/A' }}</td>
                                    
                                    <td class="px-6 py-4 flex flex-col gap-1">
                                        <span class="text-emerald-500 font-bold text-[10px] uppercase">
                                            🟢 {{ $cuenta->usuarioAsignado->Nombre ?? 'SIN ASIGNAR' }}
                                        </span>
                                        <span class="text-gray-500 text-[10px] uppercase">ESTATUS: {{ $cuenta->estatus->Nombre_Estatus ?? 'SIN GESTIONAR' }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button type="button" onclick="event.stopPropagation(); abrirModalReasignar({{ $cuenta->ID_Cuenta }})" class="bg-gray-800 hover:bg-gray-700 text-white text-xs font-bold py-1.5 px-3 rounded border border-gray-600 transition-colors">
                                            Reasignar
                                        </button>
                                    </td>
                                </tr>

                                <!-- MODAL DE INFORMACIÓN COMPLETA -->
                                <div id="modalInfo{{ $cuenta->ID_Cuenta }}" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50 backdrop-blur-sm">
                                    <div class="bg-[#111111] rounded-lg border border-gray-700 p-6 w-full max-w-3xl shadow-2xl relative max-h-[90vh] overflow-y-auto m-4">
                                        
                                        <!-- Header del Modal -->
                                        <div class="flex justify-between items-center border-b border-gray-800 pb-4 mb-5">
                                            <h3 class="text-white text-lg font-bold flex items-center">
                                                <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Detalle de la Cuenta #{{ $cuenta->ID_Cuenta }}
                                            </h3>
                                            <button type="button" onclick="cerrarModalInfo({{ $cuenta->ID_Cuenta }})" class="text-gray-500 hover:text-white transition-colors">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </div>
                                        
                                        <!-- Cuerpo del Modal -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <!-- Columna Izquierda: Info del Deudor -->
                                            <div class="bg-[#1a1a1a] p-4 rounded-lg border border-gray-800">
                                                <h6 class="text-blue-400 font-bold mb-3 uppercase tracking-wider text-xs flex items-center border-b border-gray-700 pb-2">
                                                    Información del Deudor
                                                </h6>
                                                <div class="space-y-2 text-sm text-gray-300">
                                                    <p><strong class="text-gray-500">Nombre:</strong> <span class="text-white">{{ $cuenta->deudor->Nombre_Completo ?? 'N/A' }}</span></p>
                                                    <p><strong class="text-gray-500">RFC/CURP:</strong> <span class="text-white">{{ $cuenta->deudor->RFC_CURP ?? $cuenta->deudor->RFC ?? 'N/A' }}</span></p>
                                                    <p><strong class="text-gray-500">Teléfono:</strong> <span class="text-white">{{ $cuenta->deudor->Telefono_Principal ?? 'N/A' }}</span></p>
                                                    <p><strong class="text-gray-500">Correo:</strong> <span class="text-white">{{ $cuenta->deudor->Correo ?? 'N/A' }}</span></p>
                                                    <p><strong class="text-gray-500">Dirección:</strong> <span class="text-white">{{ $cuenta->deudor->Calle ?? '' }} #{{ $cuenta->deudor->Numero ?? '' }}, Col. {{ $cuenta->deudor->Colonia ?? '' }}, C.P. {{ $cuenta->deudor->CP ?? '' }}</span></p>
                                                </div>
                                            </div>
                                            
                                            <!-- Columna Derecha: Info de la Deuda -->
                                            <div class="bg-[#1a1a1a] p-4 rounded-lg border border-gray-800">
                                                <h6 class="text-red-400 font-bold mb-3 uppercase tracking-wider text-xs flex items-center border-b border-gray-700 pb-2">
                                                    Información de la Deuda
                                                </h6>
                                                <div class="space-y-2 text-sm text-gray-300">
                                                    <p><strong class="text-gray-500">Banco Origen:</strong> <span class="text-white">{{ $cuenta->Banco_Origen }}</span></p>
                                                    <p><strong class="text-gray-500">Núm. Tarjeta:</strong> <span class="text-white">{{ $cuenta->Numero_Tarjeta ?? 'N/A' }} ({{ $cuenta->Tipo_Tarjeta ?? 'N/A' }})</span></p>
                                                    <p><strong class="text-gray-500">Monto Original:</strong> <span class="text-white">${{ number_format($cuenta->Monto_Original, 2) }}</span></p>
                                                    <p><strong class="text-gray-500">Saldo Actual:</strong> <span class="text-red-400 font-bold font-mono">${{ number_format($cuenta->Saldo_Actual, 2) }}</span></p>
                                                    <p><strong class="text-gray-500">Saldo Vencido:</strong> <span class="text-white">${{ number_format($cuenta->Saldo_Vencido ?? 0, 2) }}</span></p>
                                                    <p><strong class="text-gray-500">Intereses (S/M):</strong> <span class="text-white">${{ number_format($cuenta->Intereses_Simples ?? 0, 2) }} / ${{ number_format($cuenta->Intereses_Moratorios ?? 0, 2) }}</span></p>
                                                    <p><strong class="text-gray-500">Días de Mora:</strong> <span class="text-white">{{ $cuenta->Dias_Mora ?? 0 }} días</span></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Fila Inferior: Gestión -->
                                        <div class="mt-6 bg-[#1a1a1a] p-4 rounded-lg border border-gray-800">
                                            <h6 class="text-emerald-400 font-bold mb-3 uppercase tracking-wider text-xs flex items-center border-b border-gray-700 pb-2">
                                                Datos de Gestión Actual
                                            </h6>
                                            
                                            <!-- Sección de Estatus y Usuario -->
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-300 mb-4">
                                                <p><strong class="text-gray-500">Estatus Actual:</strong> <span class="text-white bg-gray-800 px-2 py-1 rounded">{{ $cuenta->estatus->Nombre_Estatus ?? 'Sin Estatus' }}</span></p>
                                                <p><strong class="text-gray-500">Usuario Asignado:</strong> <span class="text-white">{{ $cuenta->usuarioAsignado->Nombre ?? 'SIN ASIGNAR' }}</span></p>
                                            </div>

                                            <div class="text-sm text-gray-300 border-t border-gray-800 pt-3 mt-3">
                                                <div class="flex flex-col">
                                                    <div class="flex justify-between items-end mb-1">
                                                        <strong class="text-gray-500">Último Comentario Registrado:</strong>
                                                        @if($cuenta->fecha_ultimo_comentario)
                                                            <span class="text-xs text-gray-500 font-mono bg-[#111111] px-2 py-0.5 rounded border border-gray-800">
                                                                {{ \Carbon\Carbon::parse($cuenta->fecha_ultimo_comentario)->translatedFormat('d \d\e F \d\e Y, h:i A') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <span class="text-white italic">
                                                        {{ $cuenta->ultimo_comentario ?? 'No hay comentarios en el histórico de esta cuenta.' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Footer del Modal -->
                                        <div class="mt-6 flex justify-end">
                                            <button type="button" onclick="cerrarModalInfo({{ $cuenta->ID_Cuenta }})" class="px-6 py-2 bg-gray-800 text-white text-sm font-bold rounded-lg hover:bg-gray-700 border border-gray-600 transition-colors">
                                                Cerrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIN DEL MODAL DE INFORMACIÓN -->

                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">No hay deudores asignados para mostrar con los filtros seleccionados.</td>
                                </tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 w-full pb-2">
                @if(isset($cuentas) && $cuentas instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    {{ $cuentas->appends(request()->query())->links() }}
                @endif
            </div>

            <!-- NUEVO BOTÓN PARA EXPORTAR HISTORIAL -->
            <div class="mt-4 mb-8 flex justify-end w-full">
                <!-- Asegúrate de tener declarada la ruta 'admin.gestion_deudores.exportar' en tu web.php -->
                <a href="{{ route('admin.gestion_deudores.exportar') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-3 px-6 rounded-lg flex items-center transition-colors shadow-lg border border-emerald-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Imprimir Historial de Gestiones (Excel)
                </a>
            </div>

        </div>
    </main>

    <!-- MODAL PARA REASIGNAR USUARIO -->
    <div id="modalReasignar" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-[#111111] rounded-lg border border-gray-700 p-6 w-[28rem] shadow-2xl relative">
            <h3 class="text-white text-lg font-bold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                Reasignar Usuario
            </h3>
            <form id="formReasignar" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-gray-400 text-xs mb-2 uppercase font-bold tracking-wider">Selecciona el nuevo usuario:</label>
                    <select name="nuevo_usuario_id" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2.5 focus:ring-blue-600 focus:border-blue-600 text-sm" required>
                        <option value="" disabled selected>Seleccione un usuario...</option>
                        @if(isset($abogados))
                            @foreach($abogados as $abogado)
                                <option value="{{ $abogado->ID_Usuario }}">{{ $abogado->Nombre }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-400 text-xs mb-2 uppercase font-bold tracking-wider">Motivo de Reasignación (Comentarios):</label>
                    <textarea name="comentario" rows="3" class="w-full bg-black text-white border border-gray-700 rounded-lg p-2.5 focus:ring-blue-600 focus:border-blue-600 text-sm" required placeholder="Describe el motivo de la reasignación..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="cerrarModalReasignar()" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700 border border-gray-600 transition-colors">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded-lg hover:bg-blue-500 transition-colors shadow-lg">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ordenarPorSelect = document.getElementById('ordenar_por_select'); 
            
            if (ordenarPorSelect) {
                ordenarPorSelect.addEventListener('change', function() {
                    this.closest('form').submit(); 
                });
            }
        });

        function abrirModalInfo(idCuenta) {
            document.getElementById('modalInfo' + idCuenta).classList.remove('hidden');
            document.body.style.overflow = 'hidden'; 
        }

        function cerrarModalInfo(idCuenta) {
            document.getElementById('modalInfo' + idCuenta).classList.add('hidden');
            document.body.style.overflow = 'auto'; 
        }

        function abrirModalReasignar(idCuenta) {
            document.getElementById('modalReasignar').classList.remove('hidden');
            // La ruta arma dinámicamente el form de reasignación
            document.getElementById('formReasignar').action = '/administrador-general/gestion-deudores/' + idCuenta + '/reasignar';
        }

        function cerrarModalReasignar() {
            document.getElementById('modalReasignar').classList.add('hidden');
        }
    </script>
</body>
</html>