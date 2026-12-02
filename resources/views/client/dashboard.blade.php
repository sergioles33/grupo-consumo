<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:grid sm:grid-cols-[1fr_auto_1fr] sm:items-center">
            <!-- Espaciador izquierdo para equilibrar el icono del carrito -->
            <div class="hidden sm:block"></div>

            <h2
                class="min-w-0 text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:px-4 sm:text-3xl md:text-4xl">
                {{ __('Panel de Cliente') }}
            </h2>

            <div class="flex shrink-0 justify-center sm:justify-end">
                <x-client-cart-icon />
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <!-- Alertas de sesión (success / status / error) -->
            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-2xl border border-[#10241A]/30 bg-[#1B3B2B] px-5 py-4 text-sm font-medium text-[#EBE5DC] shadow-sm dark:border-[#FF6B35]/50 dark:bg-[#1B3B2B] dark:text-[#EBE5DC]">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[#FF6B35]"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tarjeta de bienvenida y acceso al catálogo -->
            <div
                class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">
                <h3 class="text-xl font-bold text-[#10241A] dark:text-[#EBE5DC]">
                    ¡Bienvenido a tu panel, cliente!
                </h3>
                <p class="mt-2 max-w-2xl text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                    Desde aquí puedes explorar los productos disponibles de nuestros productores locales y realizar tus
                    compras.
                </p>

                <!-- Botón de acceso al catálogo -->
                <div class="mt-6">
                    <a href="{{ route('client.products.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#FF6B35] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                        <span class="text-xl leading-none">🍇</span>
                        <span>Ver Catálogo de Productos</span>
                    </a>
                </div>
            </div>

            <!-- Tarjeta con el historial de pedidos del cliente -->
            <div
                class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#132a1e] sm:p-8">
                <h3 class="mb-6 text-xl font-bold text-[#10241A] dark:text-[#EBE5DC]">
                    🛒 Mis Pedidos
                </h3>

                @if (isset($orders) && $orders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#10241A]/20 dark:divide-[#EBE5DC]/15">
                            <thead>
                                <tr>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Nº Pedido
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Fecha
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Estado
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Total
                                    </th>
                                    <th
                                        class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Detalle / Bizum
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#10241A]/15 dark:divide-[#EBE5DC]/10">
                                @foreach ($orders as $order)
                                    <tr class="transition hover:bg-[#EAE2D3]/70 dark:hover:bg-[#0E2017]/60">
                                        <td
                                            class="whitespace-nowrap px-4 py-3.5 text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                            #{{ $order->id }}
                                        </td>
                                        <td
                                            class="whitespace-nowrap px-4 py-3.5 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm">
                                            <span
                                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold
                                                {{ $order->status === 'paid'
                                                    ? 'bg-emerald-800/15 text-[#10241A] dark:bg-emerald-400/20 dark:text-emerald-200'
                                                    : 'bg-[#FF6B35]/20 text-[#9c320c] dark:bg-[#FF6B35]/25 dark:text-[#ffb092]' }}">
                                                {{ $order->status === 'pending' ? 'Pendiente de Bizum' : $order->status }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-sm font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                                            {{ number_format($order->total, 2) }} €
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                            <a href="{{ route('client.orders.show', $order->id) }}"
                                                class="inline-flex items-center justify-center rounded-full bg-[#1B3B2B] px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#EBE5DC] shadow-sm transition hover:bg-[#10241A] dark:bg-[#EBE5DC] dark:text-[#10241A] dark:hover:bg-[#dcd4c8]">
                                                Ver detalle y Bizum →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                        Todavía no has realizado ningún pedido. Pulsa en <strong
                            class="font-bold text-[#10241A] dark:text-[#EBE5DC]">Ver Catálogo de Productos</strong> para
                        hacer tu primera compra.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>