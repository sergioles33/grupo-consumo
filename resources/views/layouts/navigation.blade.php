<nav x-data="{ open: false }"
    class="bg-[#1B3B2B] dark:bg-[#10241A] flex flex-col md:flex-row w-full shadow-md transition-colors duration-300">

    @php
        $role = Auth::user()?->role;

        $homePanel = match ($role) {
            'admin' => route('admin.dashboard'),
            'producer' => route('producer.dashboard'),
            default => route('client.dashboard'),
        };
    @endphp

    {{-- Bloque Izquierdo (1/3 Naranja - Identidad del Grupo de Consumo) --}}
    <div class="bg-[#FF6B35] px-6 sm:px-8 py-4 tracking-wide flex items-center justify-between w-full md:w-1/3">
        <a href="{{ $homePanel }}" class="flex flex-col justify-center group">
            <span class="text-3xl text-green-900 dark: font-thin leading-tight transition-colors">
                Grupo de Consumo
            </span>
            <span class="block text-xl font-sans font-thin text-white dark:text-[#EBE5DC] opacity-90 transition-colors">
                De la huerta a tu mesa
            </span>
        </a>

        <!-- Botón Hamburguesa (solo móvil) -->
        <div class="flex items-center gap-2 md:hidden">
            <button onclick="toggleDarkMode()" type="button" aria-label="Cambiar tema"
                class="p-2 text-white hover:bg-black/15 rounded-full transition">
                <svg class="theme-toggle-light-icon hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z"
                        fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
                <svg class="theme-toggle-dark-icon hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
            </button>

            <button @click="open = ! open" aria-label="Abrir menú"
                class="p-2 rounded-lg text-white hover:bg-black/15 focus:outline-none transition">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Bloque Derecho (2/3 Verde Oscuro - Navegación por Rol + Usuario) --}}
    <div :class="{ 'flex': open, 'hidden': !open }"
        class="hidden md:flex flex-col md:flex-row items-stretch md:items-center justify-between flex-1 px-6 sm:px-8 py-4 text-sm font-medium text-white w-full md:w-2/3 gap-4 border-t border-white/10 md:border-t-0">

        {{-- Enlaces según el rol --}}
        <div style="font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;"
            class="flex flex-col md:flex-row md:flex-wrap items-start md:items-center gap-3 md:gap-6">
            <a href="{{ url('/') }}" class="text-white/80 hover:text-[#FF6B35] transition">
                Portada
            </a>

            @if ($role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Panel de Administrador
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="{{ request()->routeIs('admin.products.*') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Productos
                </a>
            @elseif ($role === 'producer')
                <a href="{{ route('producer.dashboard') }}"
                    class="{{ request()->routeIs('producer.dashboard') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Panel de Productor
                </a>
                <a href="{{ route('producer.products.index') }}"
                    class="{{ request()->routeIs('producer.products.*') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Mis Productos
                </a>
            @else
                <a href="{{ route('client.dashboard') }}"
                    class="{{ request()->routeIs('client.dashboard') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Panel de Cliente
                </a>
                <a href="{{ route('client.products.index') }}"
                    class="{{ request()->routeIs('client.products.*') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Catálogo
                </a>
                <a href="{{ route('client.cart.index') }}"
                    class="{{ request()->routeIs('client.cart.*') ? 'text-[#FF6B35] underline underline-offset-4 font-semibold' : 'text-white hover:text-[#FF6B35]' }} transition">
                    Cesta
                </a>
            @endif
        </div>

        {{-- Zona Derecha: Botón Dark Mode + Menú de Usuario --}}
        <div
            class="flex items-center justify-between md:justify-end gap-3 pt-3 md:pt-0 border-t border-white/10 md:border-t-0">
            <!-- Botón Dark/Light Mode (Escritorio) -->
            <button onclick="toggleDarkMode()" type="button" aria-label="Cambiar tema"
                class="hidden md:inline-flex p-2 text-white/90 hover:text-[#FF6B35] hover:bg-white/10 focus:outline-none rounded-full transition">
                <svg class="theme-toggle-light-icon hidden w-5 h-5 text-[#FF6B35]" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z"
                        fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
                <svg class="theme-toggle-dark-icon hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
            </button>

            <!-- Dropdown de Usuario -->
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button
                        class="inline-flex items-center gap-2 bg-[#FF6B35] hover:bg-[#e05a2b] px-4 py-2 rounded-full text-white font-semibold text-xs sm:text-sm transition focus:outline-none">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>

<script>
    function syncThemeToggleIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('.theme-toggle-light-icon').forEach(el => {
            el.classList.toggle('hidden', !isDark);
        });
        document.querySelectorAll('.theme-toggle-dark-icon').forEach(el => {
            el.classList.toggle('hidden', isDark);
        });
    }

    syncThemeToggleIcons();

    function toggleDarkMode() {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }

        syncThemeToggleIcons();
    }
</script>