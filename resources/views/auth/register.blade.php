<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro - Grupo de Consumo</title>
    <x-theme-init />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-[#EBE5DC] dark:bg-[#10241A] text-[#1B3B2B] dark:text-[#EBE5DC] overflow-x-hidden flex items-center justify-center p-6 transition-colors duration-300">

    <!-- Contenedor principal en 2 columnas: ilustración a la izquierda, formulario a la derecha -->
    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 gap-10 items-center bg-white/60 dark:bg-[#1B3B2B]/60 md:bg-transparent md:dark:bg-transparent p-8 md:p-0 rounded-3xl md:rounded-none shadow-xl md:shadow-none">

        <!-- Columna izquierda: Ilustración de cesta de cosecha -->
        <div class="order-2 md:order-1 flex flex-col items-center justify-center">
            <svg class="w-72 sm:w-80 md:w-96 h-auto" viewBox="0 0 420 340" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <!-- Círculo suave de fondo -->
                <circle cx="210" cy="175" r="130" class="fill-[#1B3B2B]/10 dark:fill-[#8FB996]/10"/>

                <!-- Hojas y tallos sobresaliendo -->
                <path d="M165 145C145 105 110 95 88 108C112 126 138 135 165 145Z" fill="#4A7C59"/>
                <path d="M185 138C178 92 155 68 132 68C145 95 162 118 185 138Z" class="fill-[#1B3B2B] dark:fill-[#8FB996]"/>
                <path d="M245 140C260 95 288 75 312 80C292 104 270 122 245 140Z" fill="#4A7C59"/>
                <path d="M225 136C232 92 252 66 274 64C262 92 244 115 225 136Z" class="fill-[#2E6F40] dark:fill-[#6FA37A]"/>

                <!-- Zanahoria asomando a la izquierda -->
                <path d="M132 162L168 122C174 115 184 123 179 131L152 172L132 162Z" fill="#FF6B35"/>
                <path d="M142 152L152 157M153 139L162 144" stroke="#EBE5DC" stroke-width="2" stroke-linecap="round"/>

                <!-- Calabaza central -->
                <ellipse cx="215" cy="156" rx="44" ry="34" fill="#FF6B35"/>
                <ellipse cx="215" cy="156" rx="25" ry="34" fill="#FF7E4D"/>
                <ellipse cx="215" cy="156" rx="10" ry="34" fill="#FF6B35"/>
                <path d="M215 122C217 112 223 107 230 105" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="3.5" stroke-linecap="round"/>

                <!-- Tomate a la derecha -->
                <circle cx="272" cy="162" r="24" fill="#D94E34"/>
                <path d="M272 138L266 131M272 138L278 131M272 138V129" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.5" stroke-linecap="round"/>

                <!-- Asa de la cesta -->
                <path d="M122 178C122 112 298 112 298 178" class="stroke-[#1B3B2B] dark:stroke-[#EBE5DC]" stroke-width="7" stroke-linecap="round"/>

                <!-- Cuerpo de la cesta trenzada -->
                <path d="M106 178H314L292 268C289 280 278 288 266 288H154C142 288 131 280 128 268L106 178Z" class="fill-[#C89B6E] dark:fill-[#9C7248] stroke-[#1B3B2B] dark:stroke-[#EBE5DC]" stroke-width="3"/>

                <!-- Borde superior de la cesta -->
                <rect x="98" y="170" width="224" height="16" rx="8" class="fill-[#1B3B2B] dark:fill-[#EBE5DC]"/>

                <!-- Líneas de trenzado -->
                <path d="M118 210H302M124 242H296" class="stroke-[#1B3B2B]/40 dark:stroke-[#10241A]/50" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M162 186L170 286M210 186V286M258 186L250 286" class="stroke-[#1B3B2B]/35 dark:stroke-[#10241A]/45" stroke-width="2.5" stroke-linecap="round"/>

                <!-- Etiqueta colgante de temporada -->
                <g transform="rotate(-8 288 212)">
                    <rect x="266" y="198" width="54" height="28" rx="6" class="fill-[#EBE5DC] dark:fill-[#10241A] stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2"/>
                    <circle cx="275" cy="212" r="2.5" fill="#FF6B35"/>
                    <rect x="282" y="208" width="30" height="3.5" rx="1.75" class="fill-[#1B3B2B] dark:fill-[#EBE5DC]"/>
                    <rect x="282" y="214" width="20" height="3" rx="1.5" fill="#FF6B35"/>
                </g>
            </svg>
        </div>

        <!-- Columna derecha: Formulario de registro -->
        <div class="order-1 md:order-2 w-full max-w-md mx-auto">
            <h1 class="text-4xl sm:text-5xl font-black uppercase tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] leading-none mb-3">
                ÚNETE AL<br>GRUPO
            </h1>

            <p class="text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80 mb-6 leading-relaxed">
                Crea tu cuenta para hacer pedidos de temporada directamente a productores locales.
            </p>

            <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                @csrf

                <!-- Nombre (brote / hoja verde) -->
                <div>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 20V11" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M12 13C12 8.5 15.5 5.5 19.5 5.5C19.5 10 16.5 13 12 13Z" fill="#4A7C59"/>
                            <path d="M12 15C12 11 9 8.5 5 8.5C5 12.5 7.5 15 12 15Z" class="fill-[#2E6F40] dark:fill-[#8FB996]"/>
                        </svg>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            placeholder="{{ __('Name') }}"
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                    </div>
                    @error('name')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Correo electrónico (calabaza) -->
                <div>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2.5C12.2 4 13 4.8 14.2 5.2" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                            <ellipse cx="12" cy="13.5" rx="9.5" ry="7.5" fill="#FF6B35"/>
                            <ellipse cx="12" cy="13.5" rx="5.5" ry="7.5" fill="#FF7E4D"/>
                            <ellipse cx="12" cy="13.5" rx="2" ry="7.5" fill="#FF6B35"/>
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            placeholder="{{ __('Email') }}"
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                    </div>
                    @error('email')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teléfono (Bizum) -->
                <div>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="7" y="2.5" width="10" height="19" rx="2.5" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2"/>
                            <circle cx="12" cy="18" r="1" fill="#FF6B35"/>
                        </svg>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                            placeholder="Teléfono (Bizum) — Ej: 600123456"
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                    </div>
                    @error('phone')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rol / Tipo de cuenta -->
                <div>
                    <label for="role" class="sr-only">Tipo de cuenta</label>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5" class="stroke-[#2E6F40] dark:stroke-[#8FB996]" stroke-width="2"/>
                            <circle cx="12" cy="12" r="3" fill="#FF6B35"/>
                        </svg>
                        <select id="role" name="role" required
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] focus:outline-none focus:ring-0 focus:border-transparent">
                            <option value="client" @selected(old('role', 'client') === 'client') class="bg-white dark:bg-[#1B3B2B] text-[#1B3B2B] dark:text-[#EBE5DC]">Tipo de cuenta: Cliente</option>
                            <option value="producer" @selected(old('role') === 'producer') class="bg-white dark:bg-[#1B3B2B] text-[#1B3B2B] dark:text-[#EBE5DC]">Tipo de cuenta: Productor</option>
                        </select>
                    </div>
                    @error('role')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contraseña (pimiento verde) -->
                <div>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12.5 2.5C11.5 3.8 11.2 4.8 11.5 6" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M7.5 6.2C5.8 7.5 5.2 10.5 6 14.5C6.8 18.2 9.2 21 12 21C14.8 21 17.2 18.2 18 14.5C18.8 10.5 18.2 7.5 16.5 6.2C14.8 5.2 13.2 5.6 12 6.2C10.8 5.6 9.2 5.2 7.5 6.2Z" class="fill-[#2E6F40] dark:fill-[#4A9E62]"/>
                            <path d="M9.2 9.5C8.6 11.5 8.8 14 9.6 16" stroke="#8FB996" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="{{ __('Password') }}"
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                    </div>
                    @error('password')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirmar contraseña (pimiento verde) -->
                <div>
                    <div class="flex items-center bg-white dark:bg-[#1B3B2B] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                        <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12.5 2.5C11.5 3.8 11.2 4.8 11.5 6" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M7.5 6.2C5.8 7.5 5.2 10.5 6 14.5C6.8 18.2 9.2 21 12 21C14.8 21 17.2 18.2 18 14.5C18.8 10.5 18.2 7.5 16.5 6.2C14.8 5.2 13.2 5.6 12 6.2C10.8 5.6 9.2 5.2 7.5 6.2Z" class="fill-[#2E6F40] dark:fill-[#4A9E62]"/>
                            <path d="M9.2 9.5C8.6 11.5 8.8 14 9.6 16" stroke="#8FB996" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            placeholder="{{ __('Confirm Password') }}"
                            class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Botón y enlaces -->
                <div class="pt-2 flex flex-col items-center">
                    <button type="submit"
                        class="w-full sm:w-56 bg-[#FF6B35] hover:bg-[#e55a28] text-white font-bold uppercase tracking-wider text-xs sm:text-sm py-3 px-6 rounded-full shadow-sm transition">
                        {{ __('Register') }}
                    </button>

                    <div class="mt-4 flex flex-col items-center gap-1.5 text-sm text-[#1B3B2B] dark:text-[#EBE5DC]">
                        <a href="{{ route('login') }}" class="hover:text-[#FF6B35] font-medium transition">
                            {{ __('Already registered?') }}
                        </a>
                        <a href="{{ url('/') }}" class="text-xs text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 hover:text-[#FF6B35] transition">
                            Ir a la página principal
                        </a>
                    </div>
                </div>
            </form>
        </div>

    </div>

</body>
</html>