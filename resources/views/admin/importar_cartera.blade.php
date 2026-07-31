<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Importar Cartera</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-gray-200 min-h-screen font-sans flex">

    <!-- Menú Lateral -->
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
                <a href="#" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
                    <span>👥</span>
                    <span>Gestión de Deudores</span>
                </a>
                
                <!-- Botón Agregado: Delegación de Carteras -->
                <a href="{{ url('/administrador-general/delegacion-carteras') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-[#1a1a1a] px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300">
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
                
                <!-- Botón Importar Activo -->
                <a href="{{ route('admin.importar') }}" class="flex items-center space-x-3 bg-white text-black px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-300 mt-4">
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
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        
        <header class="bg-[#121212] border-b border-gray-800 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-xs bg-gray-800 text-gray-400 px-2.5 py-1 rounded border border-gray-700 font-mono">PROD v13.8</span>
                <h1 class="text-sm font-semibold text-gray-400 hidden sm:block">Importación de Datos</h1>
            </div>
            <div class="text-xs text-gray-500">
                {{ now()->format('d M, Y') }}
            </div>
        </header>

        <div class="p-8 max-w-4xl w-full mx-auto">
            
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white tracking-wide">Carga de Cartera Vencida</h2>
                <p class="text-xs text-gray-500 mt-1">Sube el archivo Excel (.xlsx o .csv) para actualizar las cuentas de los deudores en el sistema.</p>
            </div>

            <!-- ALERTAS DE ÉXITO Y ERROR ACTUALIZADAS -->
            @if(session('success'))
                <div id="alerta-mensaje" class="bg-green-500/20 border border-green-500/50 text-green-400 p-4 rounded-lg mb-6 text-sm font-semibold flex items-center space-x-3 shadow-lg transition-opacity duration-500">
                    <span class="text-lg">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div id="alerta-mensaje" class="bg-red-500/20 border border-red-500/50 text-red-400 p-4 rounded-lg mb-6 text-sm font-semibold flex items-center space-x-3 shadow-lg transition-opacity duration-500">
                    <span class="text-lg">❌</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Formulario de Subida CORREGIDO -->
            <form action="{{ route('admin.importar.previsualizar') }}" method="POST" enctype="multipart/form-data" class="bg-[#121212] border border-gray-800 rounded-xl p-8">
                @csrf
                
                <div class="flex items-center justify-center w-full">
                    <!-- Agregamos un ID al label para detectarlo con JS -->
                    <label id="zona-drop" for="archivo_excel" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-700 border-dashed rounded-lg cursor-pointer bg-[#1a1a1a] hover:bg-[#222222] transition-all duration-300 hover:border-gray-500">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <span class="text-4xl mb-3" id="icono-archivo">📊</span>
                            <!-- Agregamos un ID al texto para cambiarlo con JS -->
                            <p id="texto-archivo" class="mb-2 text-sm text-gray-400 text-center px-4"><span class="font-semibold text-white">Haz clic para seleccionar</span> o arrastra y suelta aquí</p>
                            <p class="text-xs text-gray-500">Archivos soportados: XLS, XLSX, CSV</p>
                        </div>
                        <input id="archivo_excel" name="archivo_excel" type="file" class="hidden" accept=".xlsx, .xls, .csv" required />
                    </label>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-white text-black px-6 py-2.5 rounded-lg font-semibold text-sm transition-all duration-300 hover:bg-gray-200">
                        Procesar Archivo Excel
                    </button>
                </div>
            </form>

        </div>
    </main>

  <!-- Script para arrastrar, soltar y previsualizar nombre del archivo -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const zonaDrop = document.getElementById('zona-drop');
            const inputArchivo = document.getElementById('archivo_excel');
            const textoArchivo = document.getElementById('texto-archivo');
            const iconoArchivo = document.getElementById('icono-archivo');
            const textoOriginal = textoArchivo.innerHTML;

            // Función para actualizar la vista cuando hay un archivo
            const actualizarVistaArchivo = (nombreArchivo) => {
                iconoArchivo.textContent = '✅'; 
                textoArchivo.innerHTML = `<span class="font-semibold text-green-400">Archivo listo:</span> <br> <span class="text-white">${nombreArchivo}</span>`;
                zonaDrop.classList.add('border-green-500', 'bg-[#1a251c]');
                zonaDrop.classList.remove('border-gray-700', 'bg-[#1a1a1a]');
            };

            // Función para reiniciar el formulario a su estado original
            const resetearVista = () => {
                inputArchivo.value = ''; // Limpiamos el input de archivos
                iconoArchivo.textContent = '📊';
                textoArchivo.innerHTML = textoOriginal;
                zonaDrop.classList.remove('border-green-500', 'bg-[#1a251c]');
                zonaDrop.classList.add('border-gray-700', 'bg-[#1a1a1a]');
            };

            // NUEVO: Detectar cuando el navegador restaura la página al usar el botón "Atrás"
            window.addEventListener('pageshow', function(event) {
                // Al cargar o regresar a la página, siempre reiniciamos la vista y el input
                resetearVista();
            });

            // Limpiamos el input al hacer clic para que siempre detecte si seleccionas el mismo archivo
            inputArchivo.addEventListener('click', function(e) {
                e.target.value = '';
            });

            // 1. Cuando seleccionan el archivo haciendo clic
            inputArchivo.addEventListener('change', function(e) {
                if (e.target.files && e.target.files.length > 0) {
                    actualizarVistaArchivo(e.target.files[0].name);
                } else {
                    resetearVista();
                }
            });

            // 2. Prevenir el comportamiento por defecto del navegador al arrastrar
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                zonaDrop.addEventListener(eventName, previenePorDefecto, false);
            });

            function previenePorDefecto(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            // 3. Efecto visual al arrastrar encima del recuadro
            ['dragenter', 'dragover'].forEach(eventName => {
                zonaDrop.addEventListener(eventName, () => {
                    if(!zonaDrop.classList.contains('border-green-500')) {
                        zonaDrop.classList.add('border-gray-400', 'bg-[#2a2a2a]');
                    }
                }, false);
            });

            // 4. Quitar efecto visual si se sale del recuadro
            ['dragleave', 'drop'].forEach(eventName => {
                zonaDrop.addEventListener(eventName, () => {
                    zonaDrop.classList.remove('border-gray-400', 'bg-[#2a2a2a]');
                }, false);
            });

            // 5. Manejar el evento de soltar el archivo
            zonaDrop.addEventListener('drop', function(e) {
                let dt = e.dataTransfer;
                let files = dt.files;

                if (files.length > 0) {
                    inputArchivo.files = files;
                    actualizarVistaArchivo(files[0].name);
                }
            }, false);

            // 6. Ocultar alerta automáticamente después de 10 segundos
            const alerta = document.getElementById('alerta-mensaje');
            if (alerta) {
                setTimeout(() => {
                    // Paso 1: Vuelve la alerta transparente de forma suave
                    alerta.classList.add('opacity-0'); 
                    
                    // Paso 2: Después de 500ms (lo que dura la transición), la quita por completo del espacio
                    setTimeout(() => {
                        alerta.style.display = 'none';
                    }, 500);
                }, 10000); // 10000 milisegundos = 10 segundos
            }
        });
    </script>
</body>
</html>