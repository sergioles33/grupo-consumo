<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:grid sm:grid-cols-[1fr_auto_1fr] sm:items-center">
            <!-- Espaciador izquierdo para equilibrar el icono del carrito -->
            <div class="hidden sm:block"></div>

            <h2
                class="min-w-0 text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:px-4 sm:text-3xl md:text-4xl">
                {{ __('Catálogo de Productos') }}
            </h2>

            <div class="flex shrink-0 justify-center sm:justify-end">
                <x-client-cart-icon />
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">
        //script alpine para que la pantalla no cambie de posicion al pulsar un favorito
        <div x-data="{
                init() {
                    const y = sessionStorage.getItem('favScroll');
                    if (y) {
                        window.scrollTo(0, Number(y));
                        sessionStorage.removeItem('favScroll');
                            }
                        }
                    }" class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">

                    
            <div class="mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">

                <!-- Barra de Búsqueda y Filtros -->
                <div
                    class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-5 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-6">
                    <form method="GET" action="{{ route('client.products.index') }}"
                        class="flex flex-col gap-3 sm:flex-row sm:items-center">

                        @if (!empty($onlyFavorites))
                            <input type="hidden" name="favorites" value="1">
                        @endif

                        <!-- Campo de texto -->
                        <input type="text" name="search" value="{{ $search ?? '' }}"
                            placeholder="Buscar por nombre o descripción..."
                            class="w-full rounded-full border border-[#10241A]/25 bg-[#EAE2D3]/70 px-5 py-2.5 text-sm text-[#10241A] placeholder-[#1B3B2B]/50 shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/45 dark:focus:border-[#FF6B35]">

                        <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                            <!-- Botón Buscar -->
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#FF6B35] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                                <span class="text-base leading-none">🔍</span>
                                <span>Buscar</span>
                            </button>

                            <!-- Botón Favoritos -->
                            <a href="{{ route('client.products.index', array_filter(['search' => $search ?? null, 'favorites' => empty($onlyFavorites) ? 1 : null])) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-full border px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition {{ !empty($onlyFavorites)
                                    ? 'border-[#FF6B35] bg-[#FF6B35]/15 text-[#9c320c] dark:text-[#ffb092]'
                                    : 'border-[#10241A]/30 text-[#10241A] hover:bg-[#EAE2D3] dark:border-[#EBE5DC]/25 dark:text-[#EBE5DC] dark:hover:bg-[#0E2017]' }}">
                                <span class="text-base leading-none">{{ !empty($onlyFavorites) ? '♥' : '♡' }}</span>
                                <span>Favoritos</span>
                            </a>

                            <!-- Botón Ver Todos / Limpiar -->
                            <a href="{{ route('client.products.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-full border border-[#10241A]/30 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#10241A] transition hover:bg-[#EAE2D3] dark:border-[#EBE5DC]/25 dark:text-[#EBE5DC] dark:hover:bg-[#0E2017]">
                                <span class="text-base leading-none">📋</span>
                                <span>Ver Todos</span>
                            </a>
                        </div>

                    </form>
                </div>

                <!-- Grid de Productos -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @forelse($products as $product)
                        @php
                            $isFavorite = in_array($product->id, $favoriteIds ?? [], true);
                        @endphp

                        <div
                            class="flex flex-col justify-between overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md dark:border-[#EBE5DC]/15 dark:bg-[#163023]">

                            <div>
                                <!-- CONTENEDOR DE LA IMAGEN -->
                                <div class="overflow-hidden border-b border-[#10241A]/15 dark:border-[#EBE5DC]/10">
                                    <img src="{{ $product->image ? asset($product->image) : 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&q=80&w=600' }}"
                                        alt="{{ $product->name }}"
                                        class="h-48 w-full object-cover transition duration-300 hover:scale-105">
                                </div>

                                <div class="p-5 pb-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-lg font-bold leading-snug text-[#10241A] dark:text-[#EBE5DC]">
                                            {{ $product->name }}
                                        </h3>

                                        <form action="{{ route('client.products.favorite', $product) }}" method="POST"
                                            class="shrink-0"
                                            @submit="sessionStorage.setItem('favScroll', window.scrollY)">
                                            @csrf
                                            <button type="submit"
                                                aria-label="{{ $isFavorite ? 'Quitar de favoritos' : 'Añadir a favoritos' }}"
                                                title="{{ $isFavorite ? 'Quitar de favoritos' : 'Añadir a favoritos' }}"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border text-lg leading-none transition {{ $isFavorite
                                                    ? 'border-[#FF6B35] bg-[#FF6B35]/15 text-[#d94e1f] dark:text-[#FF6B35]'
                                                    : 'border-[#10241A]/20 bg-[#EAE2D3]/70 text-[#10241A] hover:bg-[#EAE2D3] dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:hover:bg-[#1B3B2B]' }}">
                                                <span>{{ $isFavorite ? '♥' : '♡' }}</span>
                                            </button>
                                        </form>
                                    </div>

                                    <p class="mt-1.5 line-clamp-2 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                                        {{ $product->description }}
                                    </p>

                                    <!-- Stock y Tipo de Unidad -->
                                    <div class="mt-3">
                                        <span
                                            class="inline-flex items-center rounded-full border border-[#10241A]/15 bg-[#EAE2D3] px-3 py-1 text-xs font-bold text-[#10241A] dark:border-[#EBE5DC]/15 dark:bg-[#0E2017] dark:text-[#EBE5DC]/90">
                                            Disponibles: {{ $product->stock }} {{ $product->unit_type }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Precio y Formulario de Añadir al Carrito -->
                            <div
                                class="mt-2 flex items-center justify-between gap-2 border-t border-[#10241A]/20 p-5 pt-4 dark:border-[#EBE5DC]/15">
                                <span class="text-xl font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                                    {{ number_format($product->price, 2) }} €
                                </span>

                                <!-- Formulario para añadir al carrito -->
                                <form action="{{ route('client.cart.add', $product->id) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf

                                    <!-- Input para elegir cantidad / kilos -->
                                    <input type="number" name="quantity" value="1" min="0.1" step="0.01"
                                        max="{{ $product->stock }}" aria-label="Cantidad"
                                        class="w-16 rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-2.5 py-1.5 text-center text-sm font-bold text-[#10241A] outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">

                                    <!-- Botón de Añadir -->
                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-full bg-[#FF6B35] px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                                        Añadir
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty
                        <div
                            class="col-span-full rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] py-12 text-center text-sm font-medium text-[#1B3B2B]/85 dark:border-[#EBE5DC]/15 dark:bg-[#163023] dark:text-[#EBE5DC]/85">
                            {{ !empty($onlyFavorites) ? 'Aún no tienes productos guardados en favoritos.' : 'No hay productos disponibles en este momento.' }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
