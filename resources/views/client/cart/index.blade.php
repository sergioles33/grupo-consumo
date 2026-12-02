<x-app-layout>
    <x-slot name="header">
        <h2
            class="text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:text-3xl md:text-4xl">
            {{ __('Panel de Cliente - Cesta') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <!-- Alertas de sesión -->
            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-2xl border border-[#10241A]/30 bg-[#1B3B2B] px-5 py-4 text-sm font-medium text-[#EBE5DC] shadow-sm dark:border-[#FF6B35]/50 dark:bg-[#1B3B2B] dark:text-[#EBE5DC]">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[#FF6B35]"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="flex items-center gap-3 rounded-2xl border border-red-400/50 bg-red-100/90 px-5 py-4 text-sm font-medium text-red-900 shadow-sm dark:border-red-500/30 dark:bg-red-950/70 dark:text-red-200">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-red-500"></span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div
                class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">

                @if (session('cart') && count(session('cart')) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#10241A]/20 text-left dark:divide-[#EBE5DC]/15">
                            <thead>
                                <tr>
                                    <th
                                        class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Producto
                                    </th>
                                    <th
                                        class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Precio
                                    </th>
                                    <th
                                        class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Cantidad
                                    </th>
                                    <th
                                        class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Subtotal
                                    </th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#10241A]/15 dark:divide-[#EBE5DC]/10">
                                @php $total = 0; @endphp
                                @foreach (session('cart') as $id => $details)
                                    @php
                                        $subtotal = $details['price'] * $details['quantity'];
                                        $total += $subtotal;
                                    @endphp
                                    <tr class="transition hover:bg-[#EAE2D3]/70 dark:hover:bg-[#0E2017]/60">
                                        <td class="px-4 py-3.5 text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                            {{ $details['name'] }}
                                        </td>
                                        <td
                                            class="whitespace-nowrap px-4 py-3.5 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/85">
                                            {{ number_format($details['price'], 2) }} €
                                        </td>
                                        <td
                                            class="whitespace-nowrap px-4 py-3.5 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/85">
                                            {{ $details['quantity'] }} {{ $details['unit_type'] }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                                            {{ number_format($subtotal, 2) }} €
                                        </td>
                                        {{-- Botón para eliminar --}}
                                        <td class="whitespace-nowrap px-4 py-3.5 text-center">
                                            <form action="{{ route('client.cart.remove', $id) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Eliminar producto"
                                                    class="inline-flex items-center gap-1 text-xs font-bold uppercase tracking-wider text-red-700 underline-offset-4 transition hover:text-red-900 hover:underline dark:text-red-400 dark:hover:text-red-300">
                                                    ✕ Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Total general -->
                    <div
                        class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#10241A]/20 bg-[#EAE2D3] px-6 py-4 dark:border-[#EBE5DC]/15 dark:bg-[#0E2017]">
                        <span class="text-lg font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            Total a pagar:
                        </span>
                        <span class="text-2xl font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                            {{ number_format($total, 2) }} €
                        </span>
                    </div>

                    <!-- Formulario y botones de acción -->
                    <form action="{{ route('client.orders.store') }}" method="POST" class="mt-6 space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="delivery_date"
                                    class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                    Fecha de entrega deseada (opcional)
                                </label>
                                <input type="date" id="delivery_date" name="delivery_date"
                                    value="{{ old('delivery_date') }}"
                                    class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:[color-scheme:dark] dark:focus:border-[#FF6B35]">
                            </div>

                            <div>
                                <label for="observations"
                                    class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                    Observaciones / notas del pedido (opcional)
                                </label>
                                <input type="text" id="observations" name="observations"
                                    value="{{ old('observations') }}"
                                    placeholder="Ej. Llamar al llegar o detalles de entrega"
                                    class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] placeholder-[#1B3B2B]/50 shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/45 dark:focus:border-[#FF6B35]">
                            </div>
                        </div>

                        <div
                            class="flex flex-wrap items-center justify-between gap-3 border-t border-[#10241A]/20 pt-6 dark:border-[#EBE5DC]/15">
                            <a href="{{ route('client.products.index') }}"
                                class="inline-flex items-center justify-center rounded-full border border-[#10241A]/30 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#10241A] transition hover:bg-[#EAE2D3] dark:border-[#EBE5DC]/25 dark:text-[#EBE5DC] dark:hover:bg-[#0E2017]">
                                ← Seguir Comprando
                            </a>

                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-full bg-[#FF6B35] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                                Confirmar Pedido
                            </button>
                        </div>
                    </form>
                @else
                    <div class="py-12 text-center">
                        <p class="mb-5 text-lg font-medium text-[#1B3B2B]/85 dark:text-[#EBE5DC]/85">
                            Tu carrito está vacío.
                        </p>
                        <a href="{{ route('client.products.index') }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#FF6B35] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                            Ir al Catálogo
                        </a>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>