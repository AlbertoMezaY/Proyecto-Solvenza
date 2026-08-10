<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Gestión de Usuarios</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex relative">

    <!-- BARRA LATERAL -->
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
                    <span>📊</span> <span>Inicio (Dashboard)</span>
                </a>
                
                <!-- GESTIÓN DE USUARIOS (ACTIVO) -->
                <a href="#" class="flex items-center space-x-3 bg-white text-black px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 shadow-md">
                    <span>👨‍💻</span> <span>Gestión de Usuarios</span>
                </a>
                
                <a href="{{ route('admin.gestion_deudores') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👥</span> <span>Gestión de Deudores</span>
                </a>

                <a href="{{ route('admin.delegacion') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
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
                    <span>🚪</span> <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-medium text-gray-400">Directorio de Personal</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <div class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-white tracking-wide">Gestión de Usuarios</h2>
                    <p class="text-sm text-gray-500 mt-1">Administra los accesos de los abogados y gestores de cobranza.</p>
                </div>
                <!-- BOTÓN PARA ABRIR EL MODAL DE NUEVO USUARIO -->
                <button onclick="abrirModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-6 py-2.5 transition-all shadow-[0_0_15px_rgba(37,99,235,0.2)] flex items-center space-x-2">
                    <span class="text-lg">+</span>
                    <span>Nuevo Usuario</span>
                </button>
            </div>

            <!-- SECCIÓN DE ALERTAS -->
            @if(session('success'))
              <div id="alerta-exito" class="bg-green-500/20 border border-green-500/50 text-green-400 p-4 rounded-lg text-sm font-semibold flex items-center space-x-3 transition-opacity duration-1000">
    <span class="text-lg">✅</span> <span>{{ session('success') }}</span>
</div>

<!-- Script para ocultar la alerta después de 5 segundos -->
<script>
    setTimeout(function() {
        let alerta = document.getElementById('alerta-exito');
        if (alerta) {
            // Paso 1: Vuelve transparente el div suavemente (gracias a tu clase duration-1000)
            alerta.style.opacity = '0';
            
            // Paso 2: Espera 1 segundo a que termine la animación y lo desaparece para que no ocupe espacio
            setTimeout(function() {
                alerta.style.display = 'none';
            }, 1000);
        }
    }, 5000); // 5000 milisegundos = 5 segundos exactos
</script>
            @endif

          @if($errors->any())
    <div id="alerta-error" class="bg-red-500/20 border border-red-500/50 text-red-400 p-4 rounded-lg text-sm font-semibold flex flex-col space-y-1 transition-opacity duration-1000">
        @foreach($errors->all() as $error)
            <div class="flex items-center space-x-3">
                <span class="text-lg">❌</span> <span>{{ $error }}</span>
            </div>
        @endforeach
    </div>
@endif

<!-- Script para ocultar la alerta de errores después de 5 segundos -->
<script>
    setTimeout(function() {
        let alertaError = document.getElementById('alerta-error');
        if (alertaError) {
            // Vuelve transparente el div suavemente
            alertaError.style.opacity = '0';
            
            // Espera 1 segundo a que termine la animación y lo desaparece
            setTimeout(function() {
                alertaError.style.display = 'none';
            }, 1000);
        }
    }, 5000); // Se oculta a los 5 segundos exactos
</script>

            <!-- TABLA DE USUARIOS DINÁMICA -->
            <div class="bg-[#121212] border border-gray-800 rounded-xl overflow-hidden mb-6">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-500 uppercase bg-[#0a0a0a] border-b border-gray-800 font-semibold tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nombre Completo</th>
                            <th scope="col" class="px-6 py-4">Correo (Usuario)</th>
                            <th scope="col" class="px-6 py-4">Rol</th>
                            <th scope="col" class="px-6 py-4">Estatus</th>
                            <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuarios as $usuario)
                            <tr class="border-b border-gray-800/50 hover:bg-[#1a1a1a] transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-200">{{ $usuario->Nombre }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $usuario->Correo }}</td>
                                <td class="px-6 py-4">
                                    @if($usuario->ID_Rol == 1)
                                        <span class="bg-amber-900/20 text-amber-400 text-xs px-2 py-1 rounded border border-amber-800/30">Administrador General</span>
                                    @elseif($usuario->ID_Rol == 2)
                                        <span class="bg-blue-900/20 text-blue-400 text-xs px-2 py-1 rounded border border-blue-800/30">Abogado Titular</span>
                                    @elseif($usuario->ID_Rol == 3)
                                        <span class="bg-purple-900/20 text-purple-400 text-xs px-2 py-1 rounded border border-purple-800/30">Gestor de Cobranza</span>
                                    @else
                                        <span class="bg-gray-900/20 text-gray-400 text-xs px-2 py-1 rounded border border-gray-800/30">Usuario</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($usuario->Activo == 1)
                                        <span class="text-green-500 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-500"></span> Activo</span>
                                    @else
                                        <span class="text-red-500 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-500"></span> Inactivo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <!-- Botón Editar -->
                                    <button type="button" onclick="abrirModalEditar({{ $usuario->ID_Usuario }})" class="text-gray-400 hover:text-white transition-colors" title="Editar Usuario">✏️</button>
                                    
                                    <!-- Botón Eliminar -->
                                    <button type="button" onclick="abrirModalEliminar({{ $usuario->ID_Usuario }})" class="text-gray-400 hover:text-red-500 transition-colors" title="Eliminar Usuario">🗑️</button>
                                </td>
                            </tr>

                            <!-- MODAL DE EDICIÓN -->
                            <div id="modal-editar-{{ $usuario->ID_Usuario }}" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity text-left">
                                <div class="bg-[#121212] border border-gray-800 rounded-xl w-full max-w-lg shadow-2xl p-6 relative">
                                    <button type="button" onclick="cerrarModalEditar({{ $usuario->ID_Usuario }})" class="absolute top-4 right-4 text-gray-500 hover:text-white text-xl">&times;</button>
                                    
                                    <h3 class="text-xl font-bold text-white mb-6">Editar Usuario</h3>
                                    
                                    <form action="{{ route('admin.usuarios.update', $usuario->ID_Usuario) }}" method="POST" class="space-y-4">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nombre Completo</label>
                                            <input type="text" name="nombre" value="{{ $usuario->Nombre }}" required class="w-full bg-black border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                                        </div>
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Correo Electrónico</label>
                                            <input type="email" name="correo" value="{{ $usuario->Correo }}" required class="w-full bg-black border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nueva Contraseña <span class="text-gray-600 text-[10px] lowercase">(opcional)</span></label>
                                                <input type="password" name="password" placeholder="Dejar en blanco para no cambiar" class="w-full bg-black border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Rol del Sistema</label>
                                                <select name="id_rol" required class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                                                    <option value="1" {{ $usuario->ID_Rol == 1 ? 'selected' : '' }}>Administrador General</option>
                                                    <option value="2" {{ $usuario->ID_Rol == 2 ? 'selected' : '' }}>Abogado Titular</option>
                                                    <option value="3" {{ $usuario->ID_Rol == 3 ? 'selected' : '' }}>Gestor de Cobranza</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mt-8 flex justify-end space-x-3 pt-4 border-t border-gray-800">
                                            <button type="button" onclick="cerrarModalEditar({{ $usuario->ID_Usuario }})" class="px-5 py-2.5 text-sm font-medium text-gray-400 hover:text-white transition-colors">Cancelar</button>
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-6 py-2.5 transition-all">Actualizar Usuario</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- MODAL DE CONFIRMACIÓN PARA ELIMINAR -->
                            <div id="modal-eliminar-{{ $usuario->ID_Usuario }}" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity text-left">
                                <div class="bg-[#121212] border border-red-900/30 rounded-xl w-full max-w-md shadow-2xl p-6 relative">
                                    <button type="button" onclick="cerrarModalEliminar({{ $usuario->ID_Usuario }})" class="absolute top-4 right-4 text-gray-500 hover:text-white text-xl">&times;</button>
                                    
                                    <div class="flex items-center space-x-3 mb-4">
                                        <span class="text-3xl">⚠️</span>
                                        <h3 class="text-xl font-bold text-white">Eliminar Usuario</h3>
                                    </div>
                                    
                                    <p class="text-gray-400 text-sm mb-6">
                                        ¿Estás seguro de que deseas eliminar a <strong class="text-white">{{ $usuario->Nombre }}</strong>? Esta acción no se puede deshacer y el usuario perderá acceso al sistema de SOLVENZA.
                                    </p>
                                    
                                    <form action="{{ route('admin.usuarios.destroy', $usuario->ID_Usuario) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-800">
                                            <button type="button" onclick="cerrarModalEliminar({{ $usuario->ID_Usuario }})" class="px-5 py-2.5 text-sm font-medium text-gray-400 hover:text-white transition-colors">Cancelar</button>
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg text-sm px-6 py-2.5 transition-all shadow-[0_0_15px_rgba(220,38,38,0.2)]">Sí, Eliminar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- FIN MODAL DE ELIMINAR -->

                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No hay usuarios registrados en el sistema.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL DE NUEVO USUARIO -->
    <div id="modal-usuario" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden z-50 flex items-center justify-center transition-opacity">
        <div class="bg-[#121212] border border-gray-800 rounded-xl w-full max-w-lg shadow-2xl p-6 relative">
            <button onclick="cerrarModal()" class="absolute top-4 right-4 text-gray-500 hover:text-white text-xl">&times;</button>
            
            <h3 class="text-xl font-bold text-white mb-6">Registrar Nuevo Usuario</h3>
            
            <form action="{{ route('admin.usuarios.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nombre Completo</label>
                    <input type="text" name="nombre" required class="w-full bg-black border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Correo Electrónico</label>
                    <input type="email" name="correo" required class="w-full bg-black border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Contraseña</label>
                        <input type="password" name="password" required class="w-full bg-black border border-gray-700 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Rol del Sistema</label>
                        <select name="id_rol" required class="w-full bg-black border border-gray-700 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none">
                            <option value="1">Administrador General</option>
                            <option value="2">Abogado Titular</option>
                            <option value="3">Gestor de Cobranza</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex justify-end space-x-3 pt-4 border-t border-gray-800">
                    <button type="button" onclick="cerrarModal()" class="px-5 py-2.5 text-sm font-medium text-gray-400 hover:text-white transition-colors">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-6 py-2.5 transition-all">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT PARA LOS MODALES -->
    <script>
        const modal = document.getElementById('modal-usuario');
        
        function abrirModal() {
            modal.classList.remove('hidden');
        }
        
        function cerrarModal() {
            modal.classList.add('hidden');
        }

        function abrirModalEditar(id) {
            const modalEditar = document.getElementById('modal-editar-' + id);
            if(modalEditar) {
                modalEditar.classList.remove('hidden');
            }
        }
        
        function cerrarModalEditar(id) {
            const modalEditar = document.getElementById('modal-editar-' + id);
            if(modalEditar) {
                modalEditar.classList.add('hidden');
            }
        }

        function abrirModalEliminar(id) {
            const modalEliminar = document.getElementById('modal-eliminar-' + id);
            if(modalEliminar) {
                modalEliminar.classList.remove('hidden');
            }
        }
        
        function cerrarModalEliminar(id) {
            const modalEliminar = document.getElementById('modal-eliminar-' + id);
            if(modalEliminar) {
                modalEliminar.classList.add('hidden');
            }
        }
    </script>
</body>
</html>