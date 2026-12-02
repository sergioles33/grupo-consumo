<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1B3B2B] dark:text-[#EBE5DC] text-center tracking-tight leading-tight px-12 sm:px-0">
                {{ __('Pedidos Recibidos') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if($orders->count() > 0)
                @foreach($orders as $order)
                    @php
                        $producerSubtotal = 0;
                    @endphp

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 p-6 text-gray-900 dark:text-gray-100 space-y-4">
                        <!-- Cabecera del pedido y datos del cliente -->
                        <div class="flex flex-wrap justify-between items-start gap-4 border-b border-gray-200 dark:border-gray-700 pb-4">
                            <div>
                                <div class="flex items-center gap-3">
                                    <h3 class="text-lg font-bold">Pedido #{{ $order->id }}</h3>
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full
                                        {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $order->status === 'pending' ? 'Pendiente de Bizum' : $order->status }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Fecha: {{ $order->created_at->format('d/m/Y H:i') }}
                                    @if($order->delivery_date)
                                        · Entrega deseada: <strong>{{ $order->delivery_date }}</strong>
                                    @endif
                                </p>
                            </div>

                            <!-- Datos del cliente -->
                            <div class="text-sm bg-gray-50 dark:bg-gray-700/50 p-3 rounded-md">
                                <p class="font-semibold text-gray-800 dark:text-gray-200">
                                    Cliente: {{ $order->user->name ?? 'Cliente' }}
                                </p>
                                @if(!empty($order->user->email))
                                    <p class="text-gray-600 dark:text-gray-400">
                                        Email: {{ $order->user->email }}
                                    </p>
                                @endif
                                @if(!empty($order->user->phone))
                                    <p class="text-gray-600 dark:text-gray-400">
                                        Teléfono: {{ $order->user->phone }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if($order->observations)
                            <div class="p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-md text-sm">
                                <span class="font-semibold">Observaciones del cliente:</span> {{ $order->observations }}
                            </div>
                        @endif

                        <!-- Productos del pedido pertenecientes a este productor -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                                        <th class="py-2 px-4">Producto</th>
                                        <th class="py-2 px-4">Cantidad</th>
                                        <th class="py-2 px-4">Precio unit.</th>
                                        <th class="py-2 px-4 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($order->products as $product)
                                        @php
                                            $unitPrice = $product->pivot->price ?? $product->price;
                                            $quantity = $product->pivot->quantity;
                                            $lineSubtotal = $unitPrice * $quantity;
                                            $producerSubtotal += $lineSubtotal;
                                        @endphp
                                        <tr>
                                            <td class="py-2.5 px-4 font-semibold">{{ $product->name }}</td>
                                            <td class="py-2.5 px-4 text-sm">
                                                {{ $quantity }} {{ $product->unit_type ?? 'ud.' }}
                                            </td>
                                            <td class="py-2.5 px-4 text-sm">
                                                {{ number_format($unitPrice, 2) }} €
                                            </td>
                                            <td class="py-2.5 px-4 font-semibold text-right">
                                                {{ number_format($lineSubtotal, 2) }} €
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Total correspondiente a este productor en el pedido -->
                        <div class="flex justify-end pt-3 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-sm font-semibold">
                                Tu total en este pedido:
                                <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400 ml-1">
                                    {{ number_format($producerSubtotal, 2) }} €
                                </span>
                            </p>
                        </div>
                    </div>
                @endforeach

                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 p-6 text-center text-gray-500 dark:text-gray-400">
                    Todavía no has recibido ningún pedido con tus productos.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>