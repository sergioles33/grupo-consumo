<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Panel de Cliente') }}
            </h2>
            <div>
                <x-client-cart-icon />
            </div>
        </div>

    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif
            <!-- Tarjeta de bienvenida y acceso al catálogo -->
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    ¡Bienvenido a tu panel, cliente!
                </h3>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Desde aquí puedes explorar los productos disponibles de nuestros productores locales y realizar tus
                    compras.
                </p>



                <!-- Botón de acceso al catálogo -->
                <div class="mt-6">
                    <a href="{{ route('client.products.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        🛍️ Ver Catálogo de Productos
                    </a>
                </div>
            </div>
            <!-- Tarjeta con el historial de pedidos del cliente resumen-->
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                    📦 Mis Pedidos
                </h3>

                @if(isset($orders) && $orders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                                    <th class="py-3 px-4">Nº Pedido</th>
                                    <th class="py-3 px-4">Fecha</th>
                                    <th class="py-3 px-4">Estado</th>
                                    <th class="py-3 px-4">Total</th>
                                    <th class="py-3 px-4 text-right">Detalle / Bizum</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-900 dark:text-gray-100">
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="py-3 px-4 font-bold">#{{ $order->id }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-600 dark:text-gray-300">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="py-3 px-4 text-sm">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $order->status === 'pending' ? 'Pendiente de Bizum' : $order->status }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 font-bold text-indigo-600 dark:text-indigo-400">
                                            {{ number_format($order->total, 2) }} €
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <a href="{{ route('client.orders.show', $order->id) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase tracking-wider hover:bg-indigo-500 transition">
                                                Ver detalle y Bizum →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Todavía no has realizado ningún pedido. Pulsa en <strong>Ver Catálogo de Productos</strong> para hacer tu primera compra.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
