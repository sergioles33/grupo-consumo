<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Grupo de Consumo') }}</title>

    <x-theme-init />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#EBE5DC] dark:bg-[#10241A] text-[#1B3B2B] dark:text-[#EBE5DC] transition-colors duration-300">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')
      <!-- Page Heading -->
        @isset($header)
            <header class="relative bg-white/70 dark:bg-[#1B3B2B]/80 border-b border-[#1B3B2B]/15 dark:border-[#EBE5DC]/15 transition-colors duration-300">
                <div class="w-full py-6 px-4 sm:px-6 lg:px-8 flex items-center gap-4">
                    <x-application-logo class="h-8 w-auto text-[#1B3B2B] dark:text-[#8FB996] shrink-0" />
                    <div class="max-w-7xl mx-auto flex-1">
                        {{ $header }}
                    </div>
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>
</body>
</html>