@extends('abogado') 

@section('content')
<div class="p-6 relative">
    
   @if(session('success'))
        <div id="alerta-exito" class="mb-4 p-4 bg-green-900/50 border border-green-500 text-green-300 rounded transition-opacity duration-1000">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div id="alerta-error-sesion" class="mb-4 p-4 bg-red-900/50 border border-red-500 text-red-300 rounded transition-opacity duration-1000">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div id="alerta-errores" class="mb-4 p-4 bg-red-900/50 border border-red-500 text-red-300 rounded transition-opacity duration-1000">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Script unificado para ocultar cualquier alerta de esta vista a los 5 segundos -->
    <script>
        setTimeout(function() {
            // Ponemos los IDs de las 3 posibles alertas
            let alertas = ['alerta-exito', 'alerta-error-sesion', 'alerta-errores'];
            
            alertas.forEach(function(id) {
                let alerta = document.getElementById(id);
                if (alerta) {
                    alerta.style.opacity = '0';
                    setTimeout(function() {
                        alerta.style.display = 'none';
                    }, 1000);
                }
            });
        }, 5000);
    </script>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Gestión de Deudores</h1>
        <p class="text-gray-400 text-sm mt-1">Cuentas asignadas a tu cartera.</p>
    </div>

    <!-- Barra de Búsqueda y Filtros -->
    <div class="bg-gray-900 rounded-lg shadow-lg p-4 mb-6 border border-gray-800">
        <div class="flex flex-wrap lg:flex-nowrap justify-between gap-6 items-end">
            
            <form method="GET" action="{{ route('abogado.deudores') }}" id="form-filtros" class="flex flex-wrap gap-4 items-end flex-grow">
                
                @if(request('ordenar'))
                    <input type="hidden" name="ordenar" value="{{ request('ordenar') }}">
                @endif
                
                <!-- Parámetro de Dashboard Mantenido Oculto -->
                @if(request('buscar_cuenta'))
                    <input type="hidden" name="buscar_cuenta" value="{{ request('buscar_cuenta') }}">
                @endif

                <div class="flex-1 min-w-[200px]">
                    <label for="nombre" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Nombre Completo</label>
                    <input type="text" name="nombre" id="nombre" value="{{ request('nombre') }}" placeholder="Buscar deudor..." 
                        class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                </div>

                <div class="w-40">
                    <label for="banco" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Banco</label>
                    <select name="banco" id="banco" class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                        <option value="Todos">Todos</option>
                        @foreach($bancos as $banco)
                            <option value="{{ $banco }}" {{ request('banco') == $banco ? 'selected' : '' }}>{{ $banco }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-48">
                    <label for="estatus" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Estado</label>
                    <select name="estatus" id="estatus" class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                        <option value="Todos">Todos</option>
                        @foreach($catalogoEstatus as $est)
                            <option value="{{ $est->ID_Estatus }}" {{ request('estatus') == $est->ID_Estatus ? 'selected' : '' }}>{{ $est->Nombre_Estatus }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Buscar
                    </button>
                    <a href="{{ route('abogado.deudores') }}" class="px-4 py-2.5 bg-gray-700 hover:bg-gray-600 text-white font-bold text-sm rounded transition-colors flex items-center">
                        Limpiar
                    </a>
                </div>
            </form>

            <div class="hidden lg:block w-px bg-gray-700 h-14"></div>

            <div class="w-56">
                <label for="ordenar_select" class="block text-gray-400 text-xs font-bold mb-2 uppercase">Ordenar por</label>
                <select id="ordenar_select" class="w-full bg-gray-950 border border-gray-700 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5" onchange="ordenarResultados(this.value)">
                    <option value="">Por Defecto</option>
                    <option value="monto_desc" {{ request('ordenar') == 'monto_desc' ? 'selected' : '' }}>Deuda (Mayor a Menor)</option>
                    <option value="monto_asc" {{ request('ordenar') == 'monto_asc' ? 'selected' : '' }}>Deuda (Menor a Mayor)</option>
                    <option value="az" {{ request('ordenar') == 'az' ? 'selected' : '' }}>Nombre (A - Z)</option>
                    <option value="za" {{ request('ordenar') == 'za' ? 'selected' : '' }}>Nombre (Z - A)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tabla de Deudores -->
    <div class="bg-gray-900 rounded-lg shadow-lg overflow-hidden border border-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm text-gray-300">
                <thead class="bg-gray-950 uppercase text-gray-500 font-semibold text-xs border-b border-gray-800">
                    <tr>
                        <th class="px-6 py-4">Nombre Completo</th>
                        <th class="px-6 py-4">Deuda Total</th>
                        <th class="px-6 py-4">Quita Máxima</th>
                        <th class="px-6 py-4">Quita Mínima</th>
                        <th class="px-6 py-4">Banco</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-center">Intentos</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($deudores as $deudor)
                        <tr class="btn-ver-historial cursor-pointer hover:bg-gray-800/50 transition-colors duration-200" data-deudor="{{ json_encode($deudor) }}">
                            <td class="px-6 py-4 font-medium text-white">{{ $deudor->nombre_completo }}</td>
                            <td class="px-6 py-4 text-red-400 font-semibold">
                                ${{ number_format($deudor->deuda_total, 2) }}
                            </td>
                            <td class="px-6 py-4 text-green-400 font-semibold">
                                ${{ number_format($deudor->quita_maxima ?? 0, 2) }}
                                @if(isset($deudor->porcentaje_minimo)) <span class="text-xs text-gray-500 font-normal">({{ $deudor->porcentaje_minimo }}% desc)</span> @endif
                            </td>
                            <td class="px-6 py-4 text-green-400 font-semibold">
                                ${{ number_format($deudor->quita_minima ?? 0, 2) }}
                                @if(isset($deudor->porcentaje_maximo)) <span class="text-xs text-gray-500 font-normal">({{ $deudor->porcentaje_maximo }}% desc)</span> @endif
                            </td>
                            <td class="px-6 py-4">{{ $deudor->banco }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-green-900/30 text-green-400 text-xs rounded-full border border-green-800/50">
                                    {{ $deudor->estado ?? 'En gestión' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $intentos = $deudor->total_intentos ?? 0;
                                    $intentos = $intentos > 10 ? 10 : $intentos;
                                @endphp
                                
                                @if($intentos > 0)
                                    <span class="inline-flex items-center justify-center w-6 h-6 bg-blue-900/50 text-blue-300 text-xs font-bold rounded-full border border-blue-700" title="{{ $intentos }} intento(s) registrado(s)">
                                        {{ $intentos }}
                                    </span>
                                @else
                                    <span class="text-gray-600">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $estadosFinalizados = ['Promesa de Pago', 'Revisión Legal', 'Cuenta Incobrable', 'Cuenta Pagada', 'Teléfonos Inválidos', 'Negativa de Pago', 'Convenio en Marcha'];
                                    $isEnRutaPendiente = ($deudor->estado === 'En Ruta' && $deudor->ID_Usuario_Asignado == Auth::id());
                                    $isReadOnly = in_array($deudor->estado, $estadosFinalizados) || ($deudor->estado === 'En Ruta' && !$isEnRutaPendiente);
                                @endphp
                                <button type="button" 
                                    class="btn-gestionar inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded transition-colors"
                                    data-id="{{ $deudor->ID_Cuenta }}"
                                    data-deudor="{{ json_encode($deudor) }}">
                                    {{ $isReadOnly ? 'Ver' : 'Gestionar' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-12 h-12 mb-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    <p>No se encontraron deudores con esos criterios.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Overlay - Gestión de Cuenta -->
<div id="modal-gestion" class="fixed inset-0 z-50 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
    <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-5xl my-auto relative">
        <!-- Header del Modal -->
        <div class="flex justify-between items-center border-b border-gray-700 p-4">
            <h2 class="text-xl font-bold text-white">Gestión de Cuenta</h2>
            <button type="button" id="btn-cerrar-modal" class="text-gray-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="p-6 text-sm text-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Columna: Info Deudor (FORMULARIO SEPARADO PARA DATOS) -->
                <div class="bg-gray-950 p-4 rounded-lg border border-gray-800 relative">
                    <form id="form-actualizar-datos" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="flex justify-between items-center mb-4 border-b border-gray-700 pb-2">
                            <h3 class="text-lg font-semibold text-blue-400">Datos del Cliente</h3>
                            <button type="button" id="btn-editar-datos" class="text-gray-400 hover:text-blue-400 transition" title="Editar Información">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                        </div>
                        
                        <!-- Vista Modo Lectura -->
                        <ul id="vista-lectura-datos" class="space-y-2">
                            <li><span class="font-bold text-gray-500">Nombre:</span> <span id="m-nombre"></span></li>
                            <li><span class="font-bold text-gray-500">RFC/CURP:</span> <span id="m-rfc-curp"></span></li>
                            <li><span class="font-bold text-gray-500">Teléfono:</span> <span id="m-telefono"></span></li>
                            <li><span class="font-bold text-gray-500">Correo:</span> <span id="m-correo"></span></li>
                            <li><span class="font-bold text-gray-500">Calle/Núm:</span> <span id="m-calle"></span></li>
                            <li><span class="font-bold text-gray-500">Colonia:</span> <span id="m-colonia"></span></li>
                            <li><span class="font-bold text-gray-500">Código Postal:</span> <span id="m-cp"></span></li>
                        </ul>

                        <!-- Vista Modo Edición (Oculta por defecto) -->
                        <div id="vista-edicion-datos" class="space-y-3 hidden">
                            <div>
                                <label class="block text-gray-500 text-xs font-bold mb-1">Nombre (No modificable)</label>
                                <input type="text" id="edit-nombre" readonly class="w-full bg-gray-900 border border-gray-700 text-gray-500 text-xs rounded p-2 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-gray-500 text-xs font-bold mb-1">RFC / CURP (No modificable)</label>
                                <input type="text" id="edit-rfc" readonly class="w-full bg-gray-900 border border-gray-700 text-gray-500 text-xs rounded p-2 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-xs font-bold mb-1">Teléfono</label>
                                <input type="text" id="edit-telefono" name="nuevo_telefono" class="w-full bg-gray-800 border border-gray-600 text-white text-xs rounded focus:ring-blue-500 focus:border-blue-500 block p-2">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-xs font-bold mb-1">Correo</label>
                                <input type="email" id="edit-correo" name="nuevo_correo" class="w-full bg-gray-800 border border-gray-600 text-white text-xs rounded focus:ring-blue-500 focus:border-blue-500 block p-2">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-xs font-bold mb-1">Calle y Número</label>
                                <input type="text" id="edit-calle" name="nueva_calle" class="w-full bg-gray-800 border border-gray-600 text-white text-xs rounded focus:ring-blue-500 focus:border-blue-500 block p-2">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-xs font-bold mb-1">Colonia</label>
                                <input type="text" id="edit-colonia" name="nueva_colonia" class="w-full bg-gray-800 border border-gray-600 text-white text-xs rounded focus:ring-blue-500 focus:border-blue-500 block p-2">
                            </div>
                            <div>
                                <label class="block text-gray-400 text-xs font-bold mb-1">Código Postal</label>
                                <input type="text" id="edit-cp" name="nuevo_cp" class="w-full bg-gray-800 border border-gray-600 text-white text-xs rounded focus:ring-blue-500 focus:border-blue-500 block p-2">
                            </div>
                            <div class="text-right flex justify-end gap-2 mt-4">
                                <button type="button" id="btn-cancelar-edicion" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-xs font-bold rounded transition-colors">Cancelar</button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded transition-colors">Guardar Datos</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Columna: Info Cuenta -->
                <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                    <h3 class="text-lg font-semibold text-red-400 mb-4 border-b border-gray-700 pb-2">Detalles de la Deuda</h3>
                    <ul class="space-y-2">
                        <li><span class="font-bold text-gray-500">Banco Origen:</span> <span id="m-banco"></span></li>
                        <li><span class="font-bold text-gray-500">Días de Mora:</span> <span id="m-dias"></span></li>
                        <li><span class="font-bold text-gray-500">Núm. Tarjeta:</span> <span id="m-tarjeta"></span></li>
                        <li><span class="font-bold text-gray-500">Tipo Tarjeta:</span> <span id="m-tipo-tarjeta"></span></li>
                        
                        <li class="border-t border-gray-700 mt-2 pt-2"><span class="font-bold text-gray-500">Bucket:</span> <span id="m-bucket" class="text-yellow-400"></span></li>
                        <li><span class="font-bold text-gray-500">Deuda Total Calculada:</span> <span class="text-red-400 font-bold">$<span id="m-deuda-total"></span></span></li>
                        <li><span class="font-bold text-gray-500">Quita Máxima Ofrecida:</span> <span class="text-green-400 font-bold">$<span id="m-quita-maxima"></span></span> <span id="m-pct-maximo" class="text-xs text-gray-500"></span></li>
                        <li><span class="font-bold text-gray-500">Quita Mínima Ofrecida:</span> <span class="text-green-400 font-bold">$<span id="m-quita-minima"></span></span> <span id="m-pct-minimo" class="text-xs text-gray-500"></span></li>
                    </ul>
                </div>
            </div>

            <!-- Sección de Formulario de Actualización Estatus -->
            <div class="mt-6 bg-gray-950 p-4 rounded-lg border border-gray-800">
                <h3 class="text-lg font-semibold text-green-400 mb-4 border-b border-gray-700 pb-2">Actualizar Estatus</h3>
                
                <form id="form-actualizar-estatus" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col md:flex-row items-start gap-4">
                            <!-- Select Estatus -->
                            <div class="w-full md:w-1/2">
                                <label for="select-estatus" class="block text-gray-400 font-bold mb-2">Selecciona el nuevo estatus:</label>
                                <select id="select-estatus" name="id_estatus" required class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                    @foreach($catalogoEstatusModal as $estatus)
                                        <option value="{{ $estatus->ID_Estatus }}">{{ $estatus->Nombre_Estatus }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Oculto: Selector de Gestor -->
                            <div id="div-gestor" class="w-full md:w-1/2 hidden">
                                <label for="select-gestor" class="block text-blue-400 font-bold mb-2">Asignar a Gestor de Cobranza: <span class="text-red-500">*</span></label>
                                <select id="select-gestor" name="id_gestor" class="w-full bg-gray-800 border border-blue-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                    <option value="">Selecciona un gestor...</option>
                                    @foreach($gestores as $gestor)
                                        <option value="{{ $gestor->ID_Usuario ?? $gestor->id }}">
                                            {{ isset($gestor->Nombre) ? $gestor->Nombre : (isset($gestor->name) ? $gestor->name : 'Gestor ID: ' . ($gestor->ID_Usuario ?? $gestor->id)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Oculto: Input de Despacho -->
                            <div id="div-despacho" class="w-full md:w-1/2 hidden">
                                <label for="input-despacho" class="block text-blue-400 font-bold mb-2">Asignar a Despacho: <span class="text-red-500">*</span></label>
                                <input type="text" id="input-despacho" name="despacho" placeholder="Escribe el nombre del despacho..." class="w-full bg-gray-800 border border-blue-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                            </div>
                        </div>

                        <!-- Oculto: Selección unificada de Quita y Documento -->
                        <div id="div-doc-quita" class="w-full mt-2 hidden bg-gray-900 p-4 rounded-lg border border-gray-700">
                            <h4 class="text-blue-400 font-bold mb-3 border-b border-gray-700 pb-1">Selección de Quita y Documento</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                                <div>
                                    <label for="select-monto-ruta" class="block text-gray-400 text-xs font-bold mb-2">Seleccionar Quita / Plan <span class="text-red-500">*</span></label>
                                    <select id="select-monto-ruta" name="monto_quita" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                        <option value="">Selecciona una opción...</option>
                                        <option value="" id="opt-maxima-ruta">Quita Máxima</option>
                                        <option value="" id="opt-minima-ruta">Quita Mínima</option>
                                        <option value="plan_pagos" id="opt-plan-pagos" class="hidden">Plan de Pagos</option>
                                        <option value="manual" id="opt-manual" class="hidden">Otro monto (Manual)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="documento_quita" class="block text-gray-400 text-xs font-bold mb-2">Subir Documento (PDF, DOC) <span class="text-red-500">*</span></label>
                                    <input type="file" id="documento_quita" name="documento_quita" accept=".pdf,.doc,.docx" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                                </div>
                            </div>
                            
                            <!-- Modo Lectura Documento -->
                            <div id="div-doc-lectura" class="hidden mt-4 pt-3 border-t border-gray-700">
                                <p class="text-gray-400 text-sm">Documento guardado para: <span id="m-quita-seleccionada-doc" class="text-green-400 font-bold"></span></p>
                                <a id="link-descarga-doc" href="#" target="_blank" class="inline-flex items-center gap-2 mt-2 px-3 py-1.5 bg-blue-900/50 text-blue-400 hover:text-white hover:bg-blue-600 rounded transition-colors text-sm border border-blue-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Descargar Documento Subido
                                </a>
                            </div>
                        </div>

                        <!-- Oculto: Promesa de Pago -->
                        <div id="div-promesa" class="w-full mt-2 hidden bg-gray-900 p-4 rounded-lg border border-gray-700">
                            <h4 class="text-blue-400 font-bold mb-3 border-b border-gray-700 pb-1">Detalles de la Promesa de Pago</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                                <div>
                                    <label for="monto_acordado" class="block text-gray-400 text-xs font-bold mb-2">Monto a Pagar ($) <span class="text-red-500">*</span></label>
                                    <input type="number" step="0.01" id="monto_acordado" name="monto_acordado" placeholder="0.00" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5 transition-colors">
                                </div>
                                <div>
                                    <label for="fecha_limite" class="block text-gray-400 text-xs font-bold mb-2">Fecha Límite <span class="text-red-500">*</span></label>
                                    <input type="date" id="fecha_limite" name="fecha_limite_pago" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                                </div>
                            </div>
                        </div>

                        <!-- Comentarios Generales -->
                        <div class="w-full mt-2">
                            <label for="comentarios" class="block text-gray-400 font-bold mb-2">
                                Comentarios de la gestión <span class="text-red-500">*</span>
                            </label>
                            <textarea id="comentarios" name="comentarios" rows="3" required placeholder="Describe aquí los detalles generales de la llamada o de la nueva asignación..." 
                                class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded focus:ring-blue-500 focus:border-blue-500 block p-2.5 resize-none"></textarea>
                        </div>

                        <div class="w-full text-right mt-2">
                            <button type="submit" id="btn-submit-gestion" class="w-full md:w-auto px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded transition-colors">
                                Guardar Gestión
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Overlay - Historial de Gestiones -->
<div id="modal-historial" class="fixed inset-0 z-50 hidden bg-black bg-opacity-70 flex justify-center items-center overflow-y-auto p-4">
    <div class="bg-gray-900 border border-gray-700 rounded-lg shadow-2xl w-full max-w-5xl my-auto">
        <!-- Header del Modal -->
        <div class="flex justify-between items-center border-b border-gray-700 p-4">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Historial de Gestiones
            </h2>
            <button type="button" id="btn-cerrar-historial" class="text-gray-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Cuerpo del Modal -->
        <div class="p-6 text-sm text-gray-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Columna: Info Deudor -->
                <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                    <h3 class="text-lg font-semibold text-blue-400 mb-4 border-b border-gray-700 pb-2">Datos del Cliente</h3>
                    <ul class="space-y-2">
                        <li><span class="font-bold text-gray-500">Nombre:</span> <span id="h-nombre"></span></li>
                        <li><span class="font-bold text-gray-500">RFC/CURP:</span> <span id="h-rfc-curp"></span></li>
                        <li><span class="font-bold text-gray-500">Teléfono:</span> <span id="h-telefono"></span></li>
                        <li><span class="font-bold text-gray-500">Correo:</span> <span id="h-correo"></span></li>
                    </ul>
                </div>

                <!-- Columna: Info Cuenta -->
                <div class="bg-gray-950 p-4 rounded-lg border border-gray-800">
                    <h3 class="text-lg font-semibold text-red-400 mb-4 border-b border-gray-700 pb-2">Detalles de la Deuda</h3>
                    <ul class="space-y-2">
                        <li><span class="font-bold text-gray-500">Banco Origen:</span> <span id="h-banco"></span></li>
                        <li><span class="font-bold text-gray-500">Núm. Tarjeta:</span> <span id="h-tarjeta"></span></li>
                        <li><span class="font-bold text-gray-500">Deuda Total Calculada:</span> <span class="text-red-400 font-bold">$<span id="h-deuda-total"></span></span></li>
                    </ul>
                </div>
            </div>

            <!-- Línea de Tiempo del Historial -->
            <div class="bg-gray-950 p-6 rounded-lg border border-gray-800">
                <h3 class="text-lg font-semibold text-yellow-400 mb-4 border-b border-gray-700 pb-2">Línea de Tiempo Operativa</h3>
                <div id="contenedor-historial" class="pl-2">
                    <!-- El historial se inyectará aquí dinámicamente -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function ordenarResultados(valor) {
    const url = new URL(window.location.href);
    if (valor) {
        url.searchParams.set('ordenar', valor);
    } else {
        url.searchParams.delete('ordenar');
    }
    window.location.href = url.toString();
}

document.addEventListener('DOMContentLoaded', function() {
    const modalGestion = document.getElementById('modal-gestion');
    const modalHistorial = document.getElementById('modal-historial');
    const btnCerrarGestion = document.getElementById('btn-cerrar-modal');
    const btnCerrarHistorial = document.getElementById('btn-cerrar-historial');
    
    // Elementos de edición de datos
    const formActualizarDatos = document.getElementById('form-actualizar-datos');
    const btnEditarDatos = document.getElementById('btn-editar-datos');
    const btnCancelarEdicion = document.getElementById('btn-cancelar-edicion');
    const vistaLecturaDatos = document.getElementById('vista-lectura-datos');
    const vistaEdicionDatos = document.getElementById('vista-edicion-datos');

    const formEstatus = document.getElementById('form-actualizar-estatus');
    const selectEstatus = document.getElementById('select-estatus');
    const btnSubmit = document.getElementById('btn-submit-gestion');
    
    window.abogadoId = {{ Auth::id() }};

    const divGestor = document.getElementById('div-gestor');
    const selectGestor = document.getElementById('select-gestor');
    const divDespacho = document.getElementById('div-despacho');
    const inputDespacho = document.getElementById('input-despacho');
    
    const divPromesa = document.getElementById('div-promesa');
    const inputMontoAcordado = document.getElementById('monto_acordado');
    const inputFechaLimite = document.getElementById('fecha_limite');

    const divDocQuita = document.getElementById('div-doc-quita');
    const selectMontoRuta = document.getElementById('select-monto-ruta');
    const inputDocumento = document.getElementById('documento_quita');
    const divDocLectura = document.getElementById('div-doc-lectura');
    const optMaximaRuta = document.getElementById('opt-maxima-ruta');
    const optMinimaRuta = document.getElementById('opt-minima-ruta');
    const optPlanPagos = document.getElementById('opt-plan-pagos');
    const optManual = document.getElementById('opt-manual');

    const formatterVisual = new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    window.currentDeudorIsPromesa = false;
    window.currentDeudorIsReadOnly = false;
    window.isEnRutaPendiente = false;
    window.currentDeudorHasDoc = false;

    // --- LÓGICA DE EDICIÓN DE CLIENTE ---
    btnEditarDatos.addEventListener('click', function() {
        vistaLecturaDatos.classList.add('hidden');
        vistaEdicionDatos.classList.remove('hidden');
        this.classList.add('hidden'); 
    });

    btnCancelarEdicion.addEventListener('click', function() {
        vistaEdicionDatos.classList.add('hidden');
        vistaLecturaDatos.classList.remove('hidden');
        btnEditarDatos.classList.remove('hidden'); 
        
        document.getElementById('edit-telefono').value = document.getElementById('m-telefono').textContent;
        document.getElementById('edit-correo').value = document.getElementById('m-correo').textContent;
        document.getElementById('edit-calle').value = document.getElementById('m-calle').textContent;
        document.getElementById('edit-colonia').value = document.getElementById('m-colonia').textContent;
        document.getElementById('edit-cp').value = document.getElementById('m-cp').textContent;
    });

    // ----- LÓGICA MODAL GESTIÓN ESTATUS -----
    selectEstatus.addEventListener('change', function() {
        let selectedText = this.options[this.selectedIndex]?.text;
        
        let isConvenio = (selectedText === 'Convenio en Marcha');
        let isPromesa = (selectedText === 'Promesa de Pago');
        let isEnRuta = (selectedText === 'En Ruta');
        let isDerivacion = (selectedText === 'Teléfonos Inválidos' || selectedText === 'Negativa de Pago' || selectedText === 'Promesa Rota');

        if (isEnRuta) {
            divGestor.classList.remove('hidden');
            selectGestor.setAttribute('required', 'required');
        } else {
            divGestor.classList.add('hidden');
            selectGestor.removeAttribute('required');
            selectGestor.value = '';
        }

        if (selectedText === 'Revisión Legal') {
            divDespacho.classList.remove('hidden');
            inputDespacho.setAttribute('required', 'required');
        } else {
            divDespacho.classList.add('hidden');
            inputDespacho.removeAttribute('required');
            inputDespacho.value = '';
        }

        if ((isEnRuta || isConvenio || isPromesa || isDerivacion) && !window.currentDeudorIsReadOnly) {
            divDocQuita.classList.remove('hidden');
            divDocLectura.classList.add('hidden');
            
            if (isDerivacion) {
                divDocQuita.classList.add('hidden');
                selectMontoRuta.removeAttribute('required');
                inputDocumento.removeAttribute('required');
            } else {
                selectMontoRuta.classList.remove('hidden');
                inputDocumento.parentElement.classList.remove('hidden');
                selectMontoRuta.setAttribute('required', 'required');
                inputDocumento.setAttribute('required', 'required');
                
                if (isConvenio || isEnRuta) {
                    optPlanPagos.classList.remove('hidden');
                    optManual.classList.add('hidden');
                } else if (isPromesa) {
                    optPlanPagos.classList.add('hidden');
                    optManual.classList.remove('hidden');
                }
            }
        } else {
            if (!(window.currentDeudorIsReadOnly && window.currentDeudorHasDoc)) {
                divDocQuita.classList.add('hidden');
            }
            selectMontoRuta.removeAttribute('required');
            inputDocumento.removeAttribute('required');
        }

        if (isPromesa && !window.currentDeudorIsReadOnly) {
            divPromesa.classList.remove('hidden');
            inputMontoAcordado.setAttribute('required', 'required');
            inputFechaLimite.setAttribute('required', 'required');
        } else {
            divPromesa.classList.add('hidden');
            inputMontoAcordado.removeAttribute('required');
            inputFechaLimite.removeAttribute('required');
        }
    });

    selectMontoRuta.addEventListener('change', function() {
        if (window.currentDeudorIsPromesa) return; 
        
        let estatusSeleccionado = selectEstatus.options[selectEstatus.selectedIndex]?.text;
        
        if (estatusSeleccionado === 'Promesa de Pago') {
            if (this.value !== '' && this.value !== 'plan_pagos' && this.value !== 'manual') {
                inputMontoAcordado.value = this.value;
                inputMontoAcordado.setAttribute('readonly', 'readonly');
                inputMontoAcordado.classList.remove('border-blue-500');
            } else {
                inputMontoAcordado.value = '';
                inputMontoAcordado.removeAttribute('readonly');
                inputMontoAcordado.classList.add('border-blue-500');
                if (this.value === 'manual') inputMontoAcordado.focus();
            }
        }
    });

    function abrirModalGestion(data, forzarEstatus = null) {
        vistaEdicionDatos.classList.add('hidden');
        vistaLecturaDatos.classList.remove('hidden');
        btnEditarDatos.classList.remove('hidden');

        // Asignar ruta al nuevo formulario de actualizar datos
        formActualizarDatos.action = `/abogado/deudores/actualizar-datos/${data.ID_Cuenta}`;

        document.getElementById('m-nombre').textContent = data.nombre_completo || 'N/A';
        document.getElementById('m-rfc-curp').textContent = data.RFC_CURP || 'N/A';
        document.getElementById('m-telefono').textContent = data.Telefono_Principal || '';
        document.getElementById('m-correo').textContent = data.Correo || '';
        document.getElementById('m-calle').textContent = data.Calle_Numero || '';
        document.getElementById('m-colonia').textContent = data.Colonia || '';
        document.getElementById('m-cp').textContent = data.CP || '';
        
        document.getElementById('edit-nombre').value = data.nombre_completo || '';
        document.getElementById('edit-rfc').value = data.RFC_CURP || '';
        document.getElementById('edit-telefono').value = data.Telefono_Principal || '';
        document.getElementById('edit-correo').value = data.Correo || '';
        document.getElementById('edit-calle').value = data.Calle_Numero || '';
        document.getElementById('edit-colonia').value = data.Colonia || '';
        document.getElementById('edit-cp').value = data.CP || '';

        document.getElementById('m-banco').textContent = data.banco || 'N/A';
        document.getElementById('m-dias').textContent = data.Dias_Mora || '0';
        document.getElementById('m-tarjeta').textContent = data.Numero_Tarjeta || 'N/A';
        document.getElementById('m-tipo-tarjeta').textContent = data.Tipo_Tarjeta || 'N/A';
        
        // Agregar Bucket
        document.getElementById('m-bucket').textContent = data.Nombre_Bucket ? data.Nombre_Bucket.toUpperCase() : 'NO ASIGNADO';

        window.currentQuitaMaxima = data.quita_maxima ? parseFloat(data.quita_maxima).toFixed(2) : 0;
        window.currentQuitaMinima = data.quita_minima ? parseFloat(data.quita_minima).toFixed(2) : 0;
        
        document.getElementById('m-deuda-total').textContent = formatterVisual.format(data.deuda_total || 0);
        document.getElementById('m-quita-maxima').textContent = formatterVisual.format(data.quita_maxima || 0);
        document.getElementById('m-quita-minima').textContent = formatterVisual.format(data.quita_minima || 0);
        
        // Mostrar los porcentajes
        if (data.porcentaje_minimo) {
            document.getElementById('m-pct-maximo').textContent = `(${data.porcentaje_minimo}% descuento)`;
        } else {
            document.getElementById('m-pct-maximo').textContent = '';
        }

        if (data.porcentaje_maximo) {
            document.getElementById('m-pct-minimo').textContent = `(${data.porcentaje_maximo}% descuento)`;
        } else {
            document.getElementById('m-pct-minimo').textContent = '';
        }

        optMaximaRuta.value = window.currentQuitaMaxima;
        optMaximaRuta.textContent = 'Quita Máxima ($' + formatterVisual.format(data.quita_maxima || 0) + ')';
        optMinimaRuta.value = window.currentQuitaMinima;
        optMinimaRuta.textContent = 'Quita Mínima ($' + formatterVisual.format(data.quita_minima || 0) + ')';

        formEstatus.action = `/abogado/deudores/actualizar/${data.ID_Cuenta}`;
        
        window.isEnRutaPendiente = (data.estado === 'En Ruta' && data.ID_Usuario_Asignado == window.abogadoId);
        
        const estadosBloqueados = ['Promesa de Pago', 'Revisión Legal', 'Cuenta Incobrable', 'Cuenta Pagada', 'Teléfonos Inválidos', 'Negativa de Pago', 'Convenio en Marcha'];
        
        if (!window.isEnRutaPendiente) {
            estadosBloqueados.push('En Ruta');
        }

        window.currentDeudorIsPromesa = (data.estado === 'Promesa de Pago');
        window.currentDeudorIsReadOnly = !forzarEstatus && estadosBloqueados.includes(data.estado);
        window.currentDeudorHasDoc = data.Archivo_Carta_Convenio ? true : false;

        divPromesa.classList.add('hidden');
        divGestor.classList.add('hidden');
        divDespacho.classList.add('hidden');
        divDocQuita.classList.add('hidden');
        
        inputMontoAcordado.removeAttribute('readonly');
        inputFechaLimite.removeAttribute('readonly');
        document.getElementById('comentarios').removeAttribute('readonly');
        selectMontoRuta.removeAttribute('disabled');
        selectEstatus.removeAttribute('disabled');
        selectEstatus.setAttribute('required', 'required');
        selectGestor.removeAttribute('disabled');
        inputDespacho.removeAttribute('disabled');
        document.getElementById('comentarios').value = '';

        if (window.currentDeudorIsReadOnly) {
            selectEstatus.setAttribute('disabled', 'true');
            selectEstatus.removeAttribute('required');
            btnEditarDatos.classList.add('hidden'); 
            
            let optStatus = Array.from(selectEstatus.options).find(opt => opt.text === data.estado);
            if (optStatus) selectEstatus.value = optStatus.value;

            if (data.estado === 'Promesa de Pago') {
                divPromesa.classList.remove('hidden');

                inputMontoAcordado.value = data.promesa_monto || '';
                inputFechaLimite.value = data.promesa_fecha || '';
                document.getElementById('comentarios').value = data.ultimo_comentario || 'Promesa de pago en curso.';
                
                inputMontoAcordado.setAttribute('readonly', 'true');
                inputFechaLimite.setAttribute('readonly', 'true');
                document.getElementById('comentarios').setAttribute('readonly', 'true');

                if (window.currentDeudorHasDoc) {
                    divDocQuita.classList.remove('hidden');
                    selectMontoRuta.classList.add('hidden');
                    inputDocumento.parentElement.classList.add('hidden');
                    divDocLectura.classList.remove('hidden');
                    
                    document.getElementById('m-quita-seleccionada-doc').parentElement.classList.remove('hidden');
                    document.getElementById('link-descarga-doc').classList.remove('hidden');
                    document.getElementById('m-quita-seleccionada-doc').textContent = (data.quita_seleccionada > 0) ? '$' + formatterVisual.format(data.quita_seleccionada) : 'Plan Manual / Promesa';
                    document.getElementById('link-descarga-doc').href = '/storage/' + data.Archivo_Carta_Convenio; 
                }

                btnSubmit.textContent = 'Ver Cuentas';
                btnSubmit.type = 'button';
                btnSubmit.onclick = () => window.location.href = '/abogado/cuentas';

            } else if (data.estado === 'En Ruta' || data.estado === 'Convenio en Marcha' || data.estado === 'Teléfonos Inválidos' || data.estado === 'Negativa de Pago') {
                
                if (data.estado === 'En Ruta' || data.estado === 'Teléfonos Inválidos' || data.estado === 'Negativa de Pago') {
                    divGestor.classList.remove('hidden');
                    selectGestor.value = data.ID_Usuario_Asignado || '';
                    selectGestor.setAttribute('disabled', 'true');
                }
                
                document.getElementById('comentarios').value = data.ultimo_comentario || 'Cuenta derivada / en gestión.';
                document.getElementById('comentarios').setAttribute('readonly', 'true');

                if (window.currentDeudorHasDoc) {
                    divDocQuita.classList.remove('hidden');
                    selectMontoRuta.classList.add('hidden');
                    inputDocumento.parentElement.classList.add('hidden');
                    divDocLectura.classList.remove('hidden');
                    
                    document.getElementById('m-quita-seleccionada-doc').parentElement.classList.remove('hidden');
                    document.getElementById('link-descarga-doc').classList.remove('hidden');
                    document.getElementById('m-quita-seleccionada-doc').textContent = (data.quita_seleccionada > 0) ? '$' + formatterVisual.format(data.quita_seleccionada) : 'Plan Especial';
                    document.getElementById('link-descarga-doc').href = '/storage/' + data.Archivo_Carta_Convenio; 
                }

                if (data.estado === 'En Ruta') {
                    btnSubmit.textContent = 'Ver Rutas';
                    btnSubmit.type = 'button';
                    btnSubmit.onclick = () => window.location.href = '/abogado/rutas';
                } else {
                    btnSubmit.textContent = 'Cerrar';
                    btnSubmit.type = 'button';
                    btnSubmit.onclick = () => modalGestion.classList.add('hidden');
                }

            } else {
                document.getElementById('comentarios').value = data.ultimo_comentario || 'Gestión finalizada o derivada.';
                document.getElementById('comentarios').setAttribute('readonly', 'true');

                btnSubmit.textContent = 'Cerrar';
                btnSubmit.type = 'button';
                btnSubmit.onclick = () => modalGestion.classList.add('hidden');
            }

        } else {
            btnSubmit.textContent = 'Guardar Gestión';
            btnSubmit.type = 'submit';
            btnSubmit.onclick = null;
            
            Array.from(selectEstatus.options).forEach(opt => opt.disabled = false);

            let targetEstatus = null;
            
            if (forzarEstatus) {
                targetEstatus = forzarEstatus;
            } else if (window.isEnRutaPendiente) {
                targetEstatus = 'En Ruta';
            } else if (data.ID_Estatus) {
                let existe = Array.from(selectEstatus.options).some(opt => opt.value == data.ID_Estatus);
                if (existe) {
                    selectEstatus.value = data.ID_Estatus;
                } else {
                    selectEstatus.value = '';
                }
            } else {
                selectEstatus.value = '';
            }

            if (targetEstatus) {
                let optTarget = Array.from(selectEstatus.options).find(opt => opt.text === targetEstatus);
                if (optTarget) selectEstatus.value = optTarget.value;
                
                if (window.isEnRutaPendiente || forzarEstatus === 'En Ruta') {
                    Array.from(selectEstatus.options).forEach(opt => {
                        if (opt.text !== 'En Ruta') opt.disabled = true;
                    });
                }
            }

            selectEstatus.dispatchEvent(new Event('change'));
        }

        modalGestion.classList.remove('hidden');
    }

    document.querySelectorAll('.btn-gestionar').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation(); 
            const data = JSON.parse(this.getAttribute('data-deudor'));
            abrirModalGestion(data);
        });
    });

    // ----- LÓGICA NUEVO MODAL HISTORIAL -----
    document.querySelectorAll('.btn-ver-historial').forEach(row => {
        row.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-deudor'));
            
            document.getElementById('h-nombre').textContent = data.nombre_completo || 'N/A';
            document.getElementById('h-rfc-curp').textContent = data.RFC_CURP || 'N/A';
            document.getElementById('h-telefono').textContent = data.Telefono_Principal || 'N/A';
            document.getElementById('h-correo').textContent = data.Correo || 'N/A';
            document.getElementById('h-banco').textContent = data.banco || 'N/A';
            document.getElementById('h-tarjeta').textContent = data.Numero_Tarjeta || 'N/A';
            document.getElementById('h-deuda-total').textContent = formatterVisual.format(data.deuda_total || 0);

            const contenedorHistorial = document.getElementById('contenedor-historial');
            contenedorHistorial.innerHTML = '';

            if (data.historial && data.historial.length > 0) {
                data.historial.forEach((item, index) => {
                    const numIntento = data.historial.length - index; 
                    
                    const fechaObj = new Date(item.Fecha_Hora);
                    const fechaFormateada = fechaObj.toLocaleDateString('es-MX') + ' ' + fechaObj.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
                    
                    const estatusNombre = item.Nombre_Estatus || item.Tipo_Contacto || 'Gestión General';
                    const comentarioTexto = item.comentarios || 'Sin comentarios registrados.';

                    const div = document.createElement('div');
                    div.className = 'border-l-2 border-blue-500 pl-4 py-2 mb-4 relative';
                    div.innerHTML = `
                        <div class="absolute w-3 h-3 bg-blue-500 rounded-full -left-[7px] top-3 shadow-[0_0_10px_rgba(59,130,246,0.8)]"></div>
                        <h4 class="text-white font-bold text-sm">Gestión #${numIntento} <span class="text-blue-400 font-normal text-xs ml-2">${fechaFormateada}</span></h4>
                        <p class="text-gray-400 text-xs mt-1"><span class="font-bold text-gray-500">Estatus marcado:</span> <span class="text-yellow-400">${estatusNombre}</span></p>
                        <p class="text-gray-300 text-xs mt-2 bg-gray-900 border border-gray-700 p-2.5 rounded shadow-inner">${comentarioTexto}</p>
                    `;
                    contenedorHistorial.appendChild(div);
                });
            } else {
                contenedorHistorial.innerHTML = '<p class="text-gray-500 italic text-center py-4">No hay gestiones previas registradas para este cliente.</p>';
            }

            modalHistorial.classList.remove('hidden');
        });
    });

    // ----- CERRAR MODALES -----
    btnCerrarGestion.addEventListener('click', () => {
        modalGestion.classList.add('hidden');
    });

    modalGestion.addEventListener('click', (e) => {
        if (e.target === modalGestion) {
            modalGestion.classList.add('hidden');
        }
    });

    btnCerrarHistorial.addEventListener('click', () => {
        modalHistorial.classList.add('hidden');
    });

    modalHistorial.addEventListener('click', (e) => {
        if (e.target === modalHistorial) {
            modalHistorial.classList.add('hidden');
        }
    });

    @if(session('trigger_en_ruta'))
        let idCuentaTriggerRuta = {{ session('trigger_en_ruta') }};
        let btnTriggerRuta = document.querySelector(`button[data-id="${idCuentaTriggerRuta}"]`);
        if (btnTriggerRuta) {
            let data = JSON.parse(btnTriggerRuta.getAttribute('data-deudor'));
            abrirModalGestion(data, 'En Ruta'); 
        }
    @endif

    // --- LÓGICA AUTO-ABRIR MODAL DESDE EL DASHBOARD ---
    const urlParams = new URLSearchParams(window.location.search);
    const idCuentaBuscada = urlParams.get('buscar_cuenta');

    if (idCuentaBuscada) {
        // Buscamos el botón de la cuenta específica
        const btnGestionar = document.querySelector(`.btn-gestionar[data-id="${idCuentaBuscada}"]`);
        if (btnGestionar) {
            // Hacemos scroll hacia el botón por si hay muchos registros
            btnGestionar.scrollIntoView({ behavior: 'smooth', block: 'center' });
            // Simulamos el clic con un pequeño retraso para asegurar que los elementos estén listos
            setTimeout(() => {
                btnGestionar.click();
            }, 300);
        }
    }
});
</script>
@endsection