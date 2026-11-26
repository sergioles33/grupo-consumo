<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Panel de Productor') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tarjeta de bienvenida y gestión de productos -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __('¡Bienvenido al panel de Productor!') }}

                    <div class="mt-4">
                        <a href="{{ route('producer.products.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            Gestionar mis Productos
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pedidos Recibidos -->
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100 space-y-6">
                <h3 class="text-lg font-medium">
                    📥 Pedidos Recibidos
                </h3>

                @if (isset($orders) && $orders->count() > 0)
                    <div class="space-y-6">
                        @foreach ($orders as $order)
                            @php
                                $producerSubtotal = 0;
                            @endphp

                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-5 space-y-4">
                                <!-- Cabecera del pedido y datos del cliente -->
                                <div
                                    class="flex flex-wrap justify-between items-start gap-4 border-b border-gray-200 dark:border-gray-700 pb-3">
                                    <div>
                                        <div class="flex items-center gap-3">
                                            <span class="font-bold text-base">Pedido #{{ $order->id }}</span>
                                            <span
                                                class="px-2.5 py-0.5 text-xs font-semibold rounded-full
                                                {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $order->status === 'pending' ? 'Pendiente de Bizum' : $order->status }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            Fecha: {{ $order->created_at->format('d/m/Y H:i') }}
                                            @if ($order->delivery_date)
                                                · Entrega deseada: <strong>{{ $order->delivery_date }}</strong>
                                            @endif
                                        </p>
                                    </div>

                                    <!-- Datos del cliente -->
                                    <div class="text-xs sm:text-sm bg-gray-50 dark:bg-gray-700/50 p-3 rounded-md">
                                        <p class="font-semibold">Cliente: {{ $order->user->name ?? 'Cliente' }}</p>
                                        @if (!empty($order->user->email))
                                            <p class="text-gray-600 dark:text-gray-400">Email:
                                                {{ $order->user->email }}</p>
                                        @endif
                                        @if (!empty($order->user->phone))
                                            <p class="text-gray-600 dark:text-gray-400">Teléfono:
                                                {{ $order->user->phone }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if ($order->observations)
                                    <div
                                        class="p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-md text-xs sm:text-sm">
                                        <span class="font-semibold">Observaciones:</span> {{ $order->observations }}
                                    </div>
                                @endif

                                <!-- Productos del productor dentro de este pedido -->
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                                                <th class="py-2 px-3">Producto</th>
                                                <th class="py-2 px-3">Cantidad</th>
                                                <th class="py-2 px-3">Precio unit.</th>
                                                <th class="py-2 px-3 text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                            @foreach ($order->products as $product)
                                                @php
                                                    $unitPrice = $product->pivot->price ?? $product->price;
                                                    $quantity = $product->pivot->quantity;
                                                    $lineSubtotal = $unitPrice * $quantity;
                                                    $producerSubtotal += $lineSubtotal;
                                                @endphp
                                                <tr>
                                                    <td class="py-2 px-3 font-medium">{{ $product->name }}</td>
                                                    <td class="py-2 px-3">{{ $quantity }}
                                                        {{ $product->unit_type ?? 'ud.' }}</td>
                                                    <td class="py-2 px-3">{{ number_format($unitPrice, 2) }} €</td>
                                                    <td class="py-2 px-3 font-semibold text-right">
                                                        {{ number_format($lineSubtotal, 2) }} €</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Total de este productor en el pedido y botón de confirmación -->
                                <div
                                    class="flex flex-wrap justify-between items-center gap-4 pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <div>
                                        @if ($order->status === 'pending')
                                            <form action="{{ route('producer.orders.paid', $order->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Confirmas que has recibido el pago por Bizum del Pedido #{{ $order->id }}?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition">
                                                    ✅ Confirmar Bizum recibido
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs font-semibold text-green-600 dark:text-green-400">
                                                ✔ Pago confirmado
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-sm font-semibold">
                                        Tu total en este pedido:
                                        <span class="text-base font-bold text-indigo-600 dark:text-indigo-400 ml-1">
                                            {{ number_format($producerSubtotal, 2) }} €
                                        </span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Todavía no has recibido ningún pedido con tus productos.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
