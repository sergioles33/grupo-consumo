<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Contraseña - Grupo de Consumo</title>
    <x-theme-init/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="relative min-h-screen bg-[#EBE5DC] dark:bg-[#10241A] text-[#1B3B2B] dark:text-[#EBE5DC] overflow-x-hidden flex items-center justify-center p-6 transition-colors duration-300">

    <!-- Contenedor principal en 2 columnas: formulario a la izquierda, ilustración a la derecha -->
    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 gap-10 items-center bg-white/50 dark:bg-[#1B3B2B]/50 md:bg-transparent md:dark:bg-transparent p-8 md:p-0 rounded-3xl md:rounded-none shadow-xl md:shadow-none">

        <!-- Columna izquierda -->
        <div class="w-full max-w-md mx-auto">
            <h1 class="text-4xl sm:text-5xl font-black uppercase tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] leading-none mb-4">
                RECUPERAR<br>CLAVE
            </h1>

            <p class="text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80 mb-6 leading-relaxed">
                ¿Olvidaste tu contraseña? No pasa nada. Escribe tu correo electrónico y te enviaremos un enlace para crear una nueva.
            </p>

            <!-- Mensaje de estado de sesión (enlace enviado) -->
            @if (session('status'))
                <div class="mb-4 px-4 py-3 rounded-2xl bg-green-50 dark:bg-green-950/60 border border-green-300 dark:border-green-700 text-sm text-green-800 dark:text-green-200 font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <!-- Correo electrónico (icono de calabaza) -->
                <div>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2.5C12.2 4 13 4.8 14.2 5.2" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                            <ellipse cx="12" cy="13.5" rx="9.5" ry="7.5" fill="#FF6B35"/>
                            <ellipse cx="12" cy="13.5" rx="5.5" ry="7.5" fill="#FF7E4D"/>
                            <ellipse cx="12" cy="13.5" rx="2" ry="7.5" fill="#FF6B35"/>
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                            placeholder="Correo electrónico"
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                    </div>
                    @error('email')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Botón principal -->
                <div class="pt-2 flex flex-col items-center">
                    <button type="submit"
                        class="w-full sm:w-56 bg-[#FF6B35] hover:bg-[#e55a28] text-white font-bold uppercase tracking-wider text-xs sm:text-sm py-3 px-6 rounded-full shadow-sm transition">
                        ENVIAR ENLACE
                    </button>

                    <!-- Enlaces secundarios -->
                    <div class="mt-4 flex flex-col items-center gap-1.5 text-sm text-[#1B3B2B] dark:text-[#EBE5DC]">
                        <a href="{{ route('login') }}" class="hover:text-[#FF6B35] font-medium transition">
                            ← Volver a iniciar sesión
                        </a>
                        <a href="{{ url('/') }}" class="text-xs text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 hover:text-[#FF6B35] transition">
                            Ir a la página principal
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Columna derecha: Ilustración botánica y de acceso -->
        <div class="flex flex-col items-center justify-center">
            <svg class="w-72 sm:w-80 md:w-96 h-auto" viewBox="0 0 420 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Hojas superiores estilo botánico -->
                <path d="M120 95C95 55 55 45 30 55C55 75 85 85 120 95Z" fill="#4A7C59"/>
                <path d="M135 90C125 45 100 20 75 18C90 45 110 68 135 90Z" class="fill-[#1B3B2B] dark:fill-[#8FB996]"/>
                <path d="M155 90C165 45 190 22 215 22C198 48 178 70 155 90Z" fill="#FF6B35" fill-opacity="0.85"/>
                <path d="M265 95C290 55 330 45 355 55C330 75 300 85 265 95Z" fill="#4A7C59"/>
                <path d="M250 90C260 45 285 20 310 18C295 45 275 68 250 90Z" class="fill-[#1B3B2B] dark:fill-[#8FB996]"/>
                <path d="M230 90C220 45 195 22 170 22C187 48 207 70 230 90Z" fill="#4A7C59" fill-opacity="0.8"/>

                <!-- Ventana de recuperación -->
                <rect x="75" y="95" width="270" height="165" rx="16" class="fill-white dark:fill-[#1B3B2B] stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.5"/>
                <rect x="75" y="95" width="270" height="28" rx="16" class="fill-[#1B3B2B] dark:fill-[#0B1912]"/>
                <circle cx="96" cy="109" r="4" fill="#FF6B35"/>
                <circle cx="110" cy="109" r="4" fill="#EBE5DC"/>
                <circle cx="124" cy="109" r="4" fill="#8FB996"/>

                <!-- Icono de llave/correo de recuperación -->
                <circle cx="210" cy="150" r="16" fill="#FF6B35" fill-opacity="0.18"/>
                <path d="M204 150H216M212 146L216 150L212 154" stroke="#FF6B35" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>

                <!-- Líneas simulando campos -->
                <rect x="125" y="196" width="170" height="10" rx="5" class="fill-[#EBE5DC] dark:fill-[#10241A]"/>
                <rect x="172" y="220" width="76" height="16" rx="8" fill="#FF6B35"/>

                <!-- Pequeña figura a la izquierda -->
                <circle cx="52" cy="186" r="10" class="fill-[#1B3B2B] dark:fill-[#EBE5DC]"/>
                <path d="M40 202H64L68 242H36L40 202Z" fill="#FF6B35"/>
                <path d="M42 242L38 274M62 242L66 274" class="stroke-[#1B3B2B] dark:stroke-[#EBE5DC]" stroke-width="4" stroke-linecap="round"/>
            </svg>
        </div>

    </div>

</body>
</html>