<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:grid sm:grid-cols-[1fr_auto_1fr] sm:items-center">
            <!-- Espaciador izquierdo para equilibrar el icono del carrito -->
            <div class="hidden sm:block"></div>

            <h2
                class="min-w-0 text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:px-4 sm:text-3xl md:text-4xl">
                {{ __('Detalle del Pedido #') . $order->id }}
            </h2>

            <div class="flex shrink-0 justify-center sm:justify-end">
                <x-client-cart-icon />
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-2xl border border-[#10241A]/30 bg-[#1B3B2B] px-5 py-4 text-sm font-medium text-[#EBE5DC] shadow-sm dark:border-[#FF6B35]/50 dark:bg-[#1B3B2B] dark:text-[#EBE5DC]">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[#FF6B35]"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Caja principal: Resumen del pedido -->
            <div
                class="space-y-6 overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">

                <!-- Cabecera del resumen -->
                <div
                    class="flex flex-wrap items-center justify-between gap-4 border-b border-[#10241A]/20 pb-4 dark:border-[#EBE5DC]/15">
                    <div>
                        <h3 class="text-xl font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            Resumen del Pedido #{{ $order->id }}
                        </h3>
                        <p class="mt-1 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/75">
                            Realizado el {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <a href="{{ route('client.dashboard') }}"
                        class="inline-flex items-center justify-center rounded-full bg-[#1B3B2B] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#EBE5DC] shadow-sm transition hover:bg-[#10241A] dark:bg-[#EBE5DC] dark:text-[#10241A] dark:hover:bg-[#dcd4c8]">
                        ← Volver al Panel
                    </a>
                </div>

                <!-- Datos generales del pedido -->
                <div
                    class="grid grid-cols-1 gap-4 border-b border-[#10241A]/20 pb-6 text-sm dark:border-[#EBE5DC]/15 sm:grid-cols-3">
                    <div>
                        <span class="block text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                            Estado general
                        </span>
                        <span
                            class="mt-1.5 inline-flex items-center rounded-full px-3 py-1 text-xs font-bold
                            {{ $order->status === 'paid'
                                ? 'bg-emerald-800/15 text-[#10241A] dark:bg-emerald-400/20 dark:text-emerald-200'
                                : 'bg-[#FF6B35]/20 text-[#9c320c] dark:bg-[#FF6B35]/25 dark:text-[#ffb092]' }}">
                            {{ $order->status === 'pending' ? 'Pendiente de Bizum' : $order->status }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                            Fecha de entrega deseada
                        </span>
                        <span class="mt-1.5 block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            {{ $order->delivery_date ?? 'No indicada' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/70">
                            Total del pedido
                        </span>
                        <span class="mt-1.5 block text-xl font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                            {{ number_format($order->total, 2) }} €
                        </span>
                    </div>
                </div>

                @if ($order->observations)
                    <div
                        class="rounded-2xl border border-[#10241A]/20 bg-[#EAE2D3] p-4 text-sm text-[#10241A] dark:border-[#EBE5DC]/15 dark:bg-[#0E2017] dark:text-[#EBE5DC]">
                        <span class="font-bold">Observaciones:</span>
                        <span class="text-[#1B3B2B]/90 dark:text-[#EBE5DC]/85">{{ $order->observations }}</span>
                    </div>
                @endif

                <!-- Cajas de cada productor dentro de la caja de resumen -->
                @php
                    $productsByProducer = $order->products->groupBy(function ($product) {
                        return $product->producer->id ?? ($product->user_id ?? 'sin_productor');
                    });
                    $producerNumber = 1;
                @endphp

                <div class="space-y-4">
                    @foreach ($productsByProducer as $producerKey => $producerProducts)
                        @php
                            $firstProduct = $producerProducts->first();
                            $producer = $firstProduct->producer ?? null;
                            $producerTotal = 0;
                            $isProducerPaid = $producerProducts->every(fn ($p) => (bool) ($p->pivot->is_paid ?? false));
                        @endphp

                        <!-- Caja individual por productor -->
                        <div
                            class="space-y-4 rounded-2xl border border-[#10241A]/20 bg-[#EAE2D3] p-5 dark:border-[#EBE5DC]/15 dark:bg-[#0E2017] sm:p-6">
                            <div
                                class="flex flex-wrap items-center justify-between gap-2 border-b border-[#10241A]/20 pb-3 dark:border-[#EBE5DC]/15">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h4 class="text-base font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                        Productor {{ $producerNumber++ }}: {{ $producer->name ?? 'Productor no asignado' }}
                                    </h4>
                                    <span
                                        class="inline-flex items-center rounded-full px-3 py-0.5 text-xs font-bold
                                        {{ $isProducerPaid
                                            ? 'bg-emerald-800/15 text-[#10241A] dark:bg-emerald-400/20 dark:text-emerald-200'
                                            : 'bg-[#FF6B35]/20 text-[#9c320c] dark:bg-[#FF6B35]/25 dark:text-[#ffb092]' }}">
                                        {{ $isProducerPaid ? 'Pagado' : 'Pendiente' }}
                                    </span>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full bg-[#1B3B2B] px-3.5 py-1 text-xs font-bold text-[#EBE5DC] dark:bg-[#EBE5DC] dark:text-[#10241A]">
                                    Bizum: {{ $producer->phone ?? 'No disponible' }}
                                </span>
                            </div>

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
                                        @foreach ($producerProducts as $product)
                                            @php
                                                $unitPrice = $product->pivot->price ?? $product->price;
                                                $quantity = $product->pivot->quantity;
                                                $lineSubtotal = $unitPrice * $quantity;
                                                $producerTotal += $lineSubtotal;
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

                            <div
                                class="flex items-center justify-end border-t border-[#10241A]/20 pt-3 text-sm font-bold text-[#10241A] dark:border-[#EBE5DC]/15 dark:text-[#EBE5DC]">
                                Total a pagar a {{ $producer->name ?? 'este productor' }}:
                                <span class="ml-2 text-base font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                                    {{ number_format($producerTotal, 2) }} €
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</x-app-layout>