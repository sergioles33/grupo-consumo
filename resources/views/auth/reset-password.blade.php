<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nueva Contraseña - Grupo de Consumo</title>
    <x-theme-init />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#EBE5DC] dark:bg-[#10241A] text-[#1B3B2B] dark:text-[#EBE5DC] flex items-center justify-center p-6 transition-colors duration-300">

    <div class="w-full max-w-md bg-white/80 dark:bg-[#1B3B2B]/80 rounded-3xl p-8 shadow-lg border border-[#1B3B2B]/15 dark:border-[#EBE5DC]/15">
        <h1 class="text-3xl font-black uppercase tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] leading-tight mb-2">
            NUEVA CLAVE
        </h1>
        <p class="text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80 mb-6">
            Escribe tu nueva contraseña para volver a entrar en la despensa.
        </p>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Correo (calabaza) -->
            <div>
                <div class="flex items-center bg-white dark:bg-[#10241A] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                    <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M12 2.5C12.2 4 13 4.8 14.2 5.2" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                        <ellipse cx="12" cy="13.5" rx="9.5" ry="7.5" fill="#FF6B35"/>
                        <ellipse cx="12" cy="13.5" rx="5.5" ry="7.5" fill="#FF7E4D"/>
                        <ellipse cx="12" cy="13.5" rx="2" ry="7.5" fill="#FF6B35"/>
                    </svg>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                        placeholder="Correo electrónico"
                        class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                </div>
                @error('email')
                    <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nueva contraseña (pimiento verde) -->
            <div>
                <div class="flex items-center bg-white dark:bg-[#10241A] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                    <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M12.5 2.5C11.5 3.8 11.2 4.8 11.5 6" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M7.5 6.2C5.8 7.5 5.2 10.5 6 14.5C6.8 18.2 9.2 21 12 21C14.8 21 17.2 18.2 18 14.5C18.8 10.5 18.2 7.5 16.5 6.2C14.8 5.2 13.2 5.6 12 6.2C10.8 5.6 9.2 5.2 7.5 6.2Z" class="fill-[#2E6F40] dark:fill-[#4A9E62]"/>
                        <path d="M9.2 9.5C8.6 11.5 8.8 14 9.6 16" stroke="#8FB996" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        placeholder="Nueva contraseña"
                        class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                </div>
                @error('password')
                    <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar contraseña (pimiento verde) -->
            <div>
                <div class="flex items-center bg-white dark:bg-[#10241A] rounded-full px-4 py-2.5 border border-[#1B3B2B]/20 dark:border-[#EBE5DC]/20 focus-within:border-[#1B3B2B] dark:focus-within:border-[#FF6B35] focus-within:ring-2 focus-within:ring-[#1B3B2B]/20 dark:focus-within:ring-[#FF6B35]/30 transition">
                    <svg class="w-5 h-5 mr-3 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M12.5 2.5C11.5 3.8 11.2 4.8 11.5 6" class="stroke-[#1B3B2B] dark:stroke-[#8FB996]" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M7.5 6.2C5.8 7.5 5.2 10.5 6 14.5C6.8 18.2 9.2 21 12 21C14.8 21 17.2 18.2 18 14.5C18.8 10.5 18.2 7.5 16.5 6.2C14.8 5.2 13.2 5.6 12 6.2C10.8 5.6 9.2 5.2 7.5 6.2Z" class="fill-[#2E6F40] dark:fill-[#4A9E62]"/>
                        <path d="M9.2 9.5C8.6 11.5 8.8 14 9.6 16" stroke="#8FB996" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Repetir contraseña"
                        class="w-full bg-transparent border-0 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/50 dark:placeholder-[#EBE5DC]/50 focus:outline-none focus:ring-0 focus:border-transparent">
                </div>
                @error('password_confirmation')
                    <p class="mt-1.5 ml-4 text-xs text-red-700 dark:text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex flex-col items-center">
                <button type="submit"
                    class="w-full bg-[#FF6B35] hover:bg-[#e55a28] text-white font-bold uppercase tracking-wider text-sm py-3 px-6 rounded-full shadow-sm transition">
                    GUARDAR CLAVE
                </button>

                <a href="{{ route('login') }}" class="mt-4 text-sm text-[#1B3B2B] dark:text-[#EBE5DC] hover:text-[#FF6B35] font-medium transition">
                    ← Volver a iniciar sesión
                </a>
            </div>
        </form>
    </div>

</body>
</html>