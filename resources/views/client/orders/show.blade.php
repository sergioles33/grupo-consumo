<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalle del Pedido #') . $order->id }}
            </h2>
            <div>
                <x-client-cart-icon />
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Resumen del pedido -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 p-6 text-gray-900 dark:text-gray-100">
                <div class="flex flex-wrap justify-between items-center gap-4 border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
                    <div>
                        <h3 class="text-lg font-semibold">Resumen del Pedido #{{ $order->id }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Realizado el {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <a href="{{ route('client.dashboard') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 transition">
                        ← Volver al Panel
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400 block">Estado</span>
                        <span class="mt-1 inline-block px-2.5 py-1 text-xs font-semibold rounded-full
                            {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $order->status === 'pending' ? 'Pendiente de Bizum' : $order->status }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400 block">Fecha de entrega deseada</span>
                        <span class="mt-1 font-semibold block">
                            {{ $order->delivery_date ?? 'No indicada' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400 block">Total del pedido</span>
                        <span class="mt-1 font-bold text-lg text-indigo-600 dark:text-indigo-400 block">
                            {{ number_format($order->total, 2) }} €
                        </span>
                    </div>
                </div>

                @if($order->observations)
                    <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-md text-sm">
                        <span class="font-semibold">Observaciones:</span> {{ $order->observations }}
                    </div>
                @endif
            </div>

            <!-- Productos y datos de Bizum -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 p-6 text-gray-900 dark:text-gray-100">
                <h3 class="text-lg font-semibold mb-4">
                    💳 Productos y Datos de Pago por Bizum
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                                <th class="py-3 px-4">Producto</th>
                                <th class="py-3 px-4">Productor</th>
                                <th class="py-3 px-4">Teléfono Bizum</th>
                                <th class="py-3 px-4">Cantidad</th>
                                <th class="py-3 px-4">Precio unit.</th>
                                <th class="py-3 px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($order->products as $product)
                                @php
                                    $unitPrice = $product->pivot->price ?? $product->price;
                                    $quantity = $product->pivot->quantity;
                                    $lineSubtotal = $unitPrice * $quantity;
                                @endphp
                                <tr>
                                    <td class="py-3 px-4 font-semibold">{{ $product->name }}</td>
                                    <td class="py-3 px-4 text-sm text-gray-700 dark:text-gray-300">
                                        {{ $product->producer->name ?? 'Productor no asignado' }}
                                    </td>
                                    <td class="py-3 px-4 text-sm font-bold text-green-600 dark:text-green-400">
                                        {{ $product->producer->phone ?? 'No disponible' }}
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        {{ $quantity }} {{ $product->unit_type ?? 'ud.' }}
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        {{ number_format($unitPrice, 2) }} €
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-right">
                                        {{ number_format($lineSubtotal, 2) }} €
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>