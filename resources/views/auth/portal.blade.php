<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solvenza - Portal Administrativo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* ANIMACIÓN PARA EL EFECTO DE MOVIMIENTO FLUIDO */
        @keyframes wave-motion {
            0% {
                transform: translateX(0) translateZ(0) scaleY(1);
            }
            50% {
                transform: translateX(-25%) translateZ(0) scaleY(1.05);
            }
            100% {
                transform: translateX(0) translateZ(0) scaleY(1);
            }
        }

        /* Aplicamos velocidades diferentes a cada capa para crear un efecto de profundidad real (Parallax) */
        .wave-back {
            animation: wave-motion 20s ease-in-out infinite;
        }
        .wave-mid {
            animation: wave-motion 14s ease-in-out infinite;
        }
        .wave-front {
            animation: wave-motion 8s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-black text-gray-200 min-h-screen flex items-center justify-center font-sans selection:bg-gray-700 selection:text-white relative overflow-x-hidden">

    <div class="w-full max-w-md mx-4 z-10 relative">
       <div class="text-center mb-8">
            <!-- Logo agregado aquí -->
            <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Solvenza" class="mx-auto mb-4" style="width: 80px; height: auto;">
            
            <h1 class="text-3xl font-bold tracking-widest text-white mb-2">SOLVENZA</h1>
            <p class="text-xs tracking-wider text-gray-500 uppercase">Sistema de Gestión de Cartera Vencida</p>
        </div>

        <div class="bg-[#121212] border border-gray-800 rounded-xl shadow-2xl p-8 backdrop-blur-sm transition-all duration-300 hover:border-gray-700">
            
            @if($errors->any())
                <div class="bg-red-950/50 border border-red-800 text-red-200 text-xs p-3 rounded-lg mb-4 text-center">
                    {{ $errors->first() }}
                </div>
            @endif 

            <div class="flex border-b border-gray-800 mb-6 text-center">
                <button id="tab-login" onclick="switchTab('login')" class="w-1/2 pb-3 text-sm font-semibold tracking-wide border-b-2 border-white text-white transition-all duration-300 focus:outline-none">
                    Iniciar Sesión
                </button>
                <button id="tab-register" onclick="switchTab('register')" class="w-1/2 pb-3 text-sm font-semibold tracking-wide border-b-2 border-transparent text-gray-500 hover:text-gray-300 transition-all duration-300 focus:outline-none">
                    Registrarse
                </button>
            </div>

            <div id="content-login" class="tab-content active animate-fade-in">
                <form action="{{ route('login.auth') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-gray-400 mb-2">Correo Electrónico</label>
                        <input type="email" name="correo" required class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gray-500 transition-colors duration-300" placeholder="usuario@solvenza.com">
                    </div>

                    <div>
                        <div class="flex justify-between mb-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-gray-400">Contraseña</label>
                            <a href="#" class="text-xs text-gray-500 hover:text-white transition-colors duration-300">¿Olvidaste tu contraseña?</a>
                        </div>
                        <input type="password" name="password" required class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-gray-500 transition-colors duration-300" placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full bg-white text-black font-semibold text-sm tracking-wide py-3 rounded-lg hover:bg-gray-200 active:scale-[0.99] transition-all duration-300 shadow-md">
                        Ingresar al Sistema
                    </button>
                </form>
            </div>

            <div id="content-register" class="tab-content animate-fade-in">
                <form action="{{ route('register.auth') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-gray-400 mb-1">Nombre Completo</label>
                        <input type="text" name="nombre" required class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gray-500 transition-colors duration-300" placeholder="Juan Pérez">
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-gray-400 mb-1">Correo Electrónico</label>
                        <input type="email" name="correo" required class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gray-500 transition-colors duration-300" placeholder="juan.perez@solvenza.com">
                    </div>

                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-gray-400 mb-1">Contraseña</label>
                        <input type="password" name="password" required class="w-full bg-[#1a1a1a] border border-gray-800 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gray-500 transition-colors duration-300" placeholder="••••••••">
                    </div>

              <div class="flex flex-col space-y-1">
    <label for="id_rol" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Asignar Rol Administrativo</label>
    <select name="id_rol" id="id_rol" class="w-full bg-[#1a1a1a] border border-gray-800 rounded-md text-gray-300 p-2.5 focus:outline-none focus:border-gray-600 focus:ring-1 focus:ring-gray-600 appearance-none" required>
        <option value="" disabled selected>Selecciona un rol...</option>
        @foreach($roles as $rol)
            <option value="{{ $rol->ID_Rol }}">{{ $rol->Nombre_Rol }}</option>
        @endforeach
    </select>
    
    @error('id_rol')
        <small class="text-red-500 text-xs mt-1">{{ $message }}</small>
    @enderror
</div>

                    <button type="submit" class="w-full bg-transparent border border-gray-700 text-white font-semibold text-sm tracking-wide py-3 rounded-lg hover:bg-white hover:text-black active:scale-[0.99] transition-all duration-300 mt-2">
                        Crear Cuenta
                    </button>
                </form>
            </div>

        </div>

        <div class="text-center mt-6">
            <p class="text-[10px] tracking-widest text-gray-600 uppercase">&copy; {{ date('Y') }} Solvenza S.A. Todos los derechos reservados.</p>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 w-[200%] pointer-events-none z-0 select-none leading-[0]">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="w-full h-auto drop-shadow-[0_-5px_15px_rgba(0,0,0,0.6)]">
            <path class="wave-back" fill="#141414" fill-opacity="0.7" d="M0,224L60,202.7C120,181,240,139,360,133.3C480,128,600,160,720,181.3C840,203,960,213,1080,197.3C1200,181,1320,139,1380,117.3L1440,96L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
            
            <path class="wave-mid" fill="#1c1c1c" fill-opacity="0.5" d="M0,160L48,176C96,192,192,224,288,218.7C384,213,480,171,576,170.7C672,171,768,213,864,229.3C960,245,1056,235,1152,208C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            
            <path class="wave-front" fill="#262626" d="M0,256L60,234.7C120,213,240,171,360,170.7C480,171,600,213,720,229.3C840,245,960,235,1080,208C1200,181,1320,139,1380,117.3L1440,96L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
        </svg>
    </div>

    <script>
        function switchTab(tab) {
            const loginContent = document.getElementById('content-login');
            const registerContent = document.getElementById('content-register');
            const loginTab = document.getElementById('tab-login');
            const registerTab = document.getElementById('tab-register');

            if (tab === 'login') {
                loginContent.classList.add('active');
                registerContent.classList.remove('active');
                
                loginTab.classList.replace('border-transparent', 'border-white');
                loginTab.classList.replace('text-gray-500', 'text-white');
                
                registerTab.classList.replace('border-white', 'border-transparent');
                registerTab.classList.replace('text-white', 'text-gray-500');
            } else {
                registerContent.classList.add('active');
                loginContent.classList.remove('active');
                
                registerTab.classList.replace('border-transparent', 'border-white');
                registerTab.classList.replace('text-gray-500', 'text-white');
                
                loginTab.classList.replace('border-white', 'border-transparent');
                loginTab.classList.replace('text-white', 'text-gray-500');
            }
        }
    </script>
</body>
</html>