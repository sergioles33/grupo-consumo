<x-app-layout>
    <x-slot name="header">
        <h2
            class="text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:text-3xl md:text-4xl">
            {{ __('Panel de Productor') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <!-- Alerta de sesión -->
            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-2xl border border-[#10241A]/30 bg-[#1B3B2B] px-5 py-4 text-sm font-medium text-[#EBE5DC] shadow-sm dark:border-[#FF6B35]/50 dark:bg-[#1B3B2B] dark:text-[#EBE5DC]">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[#FF6B35]"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tarjeta de bienvenida y gestión de productos -->
            <div
                class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">
                <h3 class="text-xl font-bold text-[#10241A] dark:text-[#EBE5DC]">
                    {{ __('¡Bienvenido al panel de Productor!') }}
                </h3>
                <p class="mt-2 max-w-2xl text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                    Gestiona tu catálogo de productos locales, actualiza tu stock y confirma los pagos recibidos por Bizum.
                </p>

                <div class="mt-6">
                    <a href="{{ route('producer.products.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#FF6B35] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                        <span class="text-lg leading-none">🧺</span>
                        <span>Gestionar mis Productos</span>
                    </a>
                </div>
            </div>

            <!-- Pedidos Recibidos -->
            <div
                class="space-y-6 overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">
                <h3 class="flex items-center gap-2.5 text-xl font-bold text-[#10241A] dark:text-[#EBE5DC]">
                    <span class="text-xl leading-none">📥</span>
                    <span>Pedidos Recibidos</span>
                </h3>

                @if (isset($orders) && $orders->count() > 0)
                    <div class="space-y-5">
                        @foreach ($orders as $order)
                            @php
                                $producerSubtotal = 0;
                                $isProducerPaid = $order->products->every(fn ($p) => (bool) $p->pivot->is_paid);
                            @endphp

                            <div
                                class="space-y-4 rounded-2xl border border-[#10241A]/20 bg-[#EAE2D3] p-5 dark:border-[#EBE5DC]/15 dark:bg-[#0E2017] sm:p-6">
                                <!-- Cabecera del pedido y datos del cliente -->
                                <div
                                    class="flex flex-wrap items-start justify-between gap-4 border-b border-[#10241A]/20 pb-4 dark:border-[#EBE5DC]/15">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-3">
                                            <span class="text-base font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                                Pedido #{{ $order->id }}
                                            </span>
                                            <span
                                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold
                                                {{ $isProducerPaid
                                                    ? 'bg-emerald-800/15 text-[#10241A] dark:bg-emerald-400/20 dark:text-emerald-200'
                                                    : 'bg-[#FF6B35]/20 text-[#9c320c] dark:bg-[#FF6B35]/25 dark:text-[#ffb092]' }}">
                                                {{ $isProducerPaid ? 'Tu parte cobrada' : 'Pendiente de Bizum' }}
                                            </span>
                                        </div>
                                        <p class="mt-1.5 text-xs text-[#1B3B2B]/85 dark:text-[#EBE5DC]/75">
                                            Fecha: {{ $order->created_at->format('d/m/Y H:i') }}
                                            @if ($order->delivery_date)
                                                · Entrega deseada: <strong class="font-bold text-[#10241A] dark:text-[#EBE5DC]">{{ $order->delivery_date }}</strong>
                                            @endif
                                        </p>
                                    </div>

                                    <!-- Datos del cliente -->
                                    <div
                                        class="rounded-xl border border-[#10241A]/15 bg-[#F7F3EC] px-4 py-3 text-xs text-[#10241A] dark:border-[#EBE5DC]/15 dark:bg-[#163023] dark:text-[#EBE5DC] sm:text-sm">
                                        <p class="font-bold">Cliente: {{ $order->user->name ?? 'Cliente' }}</p>
                                        @if (!empty($order->user->email))
                                            <p class="mt-0.5 text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                                                Email: {{ $order->user->email }}
                                            </p>
                                        @endif
                                        @if (!empty($order->user->phone))
                                            <p class="mt-0.5 text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                                                Teléfono: {{ $order->user->phone }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if ($order->observations)
                                    <div
                                        class="rounded-xl border border-[#10241A]/15 bg-[#F7F3EC] p-3.5 text-xs text-[#10241A] dark:border-[#EBE5DC]/15 dark:bg-[#163023] dark:text-[#EBE5DC] sm:text-sm">
                                        <span class="font-bold">Observaciones:</span>
                                        <span class="text-[#1B3B2B]/90 dark:text-[#EBE5DC]/85">{{ $order->observations }}</span>
                                    </div>
                                @endif

                                <!-- Productos del productor dentro de este pedido -->
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-[#10241A]/20 text-left dark:divide-[#EBE5DC]/15">
                                        <thead>
                                            <tr>
                                                <th
                                                    class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                                                    Producto
                                                </th>
                                                <th
                                                    class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                                                    Cantidad
                                                </th>
                                                <th
                                                    class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                                                    Precio unit.
                                                </th>
                                                <th
                                                    class="px-3 py-2 text-right text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                                                    Subtotal
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#10241A]/15 text-sm dark:divide-[#EBE5DC]/10">
                                            @foreach ($order->products as $product)
                                                @php
                                                    $unitPrice = $product->pivot->price ?? $product->price;
                                                    $quantity = $product->pivot->quantity;
                                                    $lineSubtotal = $unitPrice * $quantity;
                                                    $producerSubtotal += $lineSubtotal;
                                                @endphp
                                                <tr class="transition hover:bg-[#DFD6C7]/70 dark:hover:bg-[#163023]/70">
                                                    <td class="px-3 py-2.5 font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                                        {{ $product->name }}
                                                    </td>
                                                    <td class="px-3 py-2.5 text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                                                        {{ $quantity }} {{ $product->unit_type ?? 'ud.' }}
                                                    </td>
                                                    <td class="px-3 py-2.5 text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                                                        {{ number_format($unitPrice, 2) }} €
                                                    </td>
                                                    <td class="px-3 py-2.5 text-right font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                                        {{ number_format($lineSubtotal, 2) }} €
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Total de este productor en el pedido y botón de confirmación -->
                                <div
                                    class="flex flex-wrap items-center justify-between gap-4 border-t border-[#10241A]/20 pt-3.5 dark:border-[#EBE5DC]/15">
                                    <div>
                                        @if (! $isProducerPaid)
                                            <form action="{{ route('producer.orders.paid', $order->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Confirmas que has recibido el pago por Bizum de tu parte del Pedido #{{ $order->id }}?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1B3B2B] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#EBE5DC] shadow-sm transition hover:bg-[#10241A] dark:bg-[#EBE5DC] dark:text-[#10241A] dark:hover:bg-[#dcd4c8]">
                                                    <span class="text-sm leading-none">✅</span>
                                                    <span>Confirmar Bizum recibido</span>
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-800/15 px-3.5 py-1.5 text-xs font-bold text-[#10241A] dark:bg-emerald-400/20 dark:text-emerald-200">
                                                ✔ Pago confirmado
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                        Tu total en este pedido:
                                        <span class="ml-1.5 text-base font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                                            {{ number_format($producerSubtotal, 2) }} €
                                        </span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                        Todavía no has recibido ningún pedido con tus productos.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>