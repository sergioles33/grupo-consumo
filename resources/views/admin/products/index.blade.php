<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:grid sm:grid-cols-[1fr_auto_1fr] sm:items-center">
            <!-- Espaciador izquierdo para equilibrar el botón derecho -->
            <div class="hidden sm:block"></div>

            <h2
                class="min-w-0 text-center text-2xl font-bold leading-tight tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] sm:px-4 sm:text-3xl md:text-4xl">
                {{ __('Gestión Global de Productos') }}
            </h2>

            <div class="flex shrink-0 justify-center sm:justify-end">
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full bg-[#1B3B2B] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#EBE5DC] shadow-sm transition hover:bg-[#10241A] dark:bg-[#EBE5DC] dark:text-[#10241A] dark:hover:bg-[#dcd4c8]">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    <span>Volver al Panel</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#EBE5DC] py-12 dark:bg-[#10241A]">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="rounded-2xl border border-emerald-700/25 bg-emerald-100/80 p-4 text-sm font-medium text-[#1B3B2B] dark:border-emerald-400/20 dark:bg-[#1e4230] dark:text-[#EBE5DC]">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl border border-[#1B3B2B]/10 bg-[#f6f2ec] p-6 shadow-sm dark:border-[#EBE5DC]/10 dark:bg-[#1B3B2B] sm:p-8">
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <h3 class="text-lg font-bold text-[#1B3B2B] dark:text-[#EBE5DC]">
                        📦 Todos los Productos ({{ $products->total() }})
                    </h3>
                    <a href="{{ route('admin.products.create') }}"
                        class="inline-flex items-center justify-center rounded-full bg-[#FF6B35] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                        + Nuevo Producto
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#1B3B2B]/15 dark:divide-[#EBE5DC]/15">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">Imagen</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">Nombre</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">Productor</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">Precio</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">Stock</th>
                                <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1B3B2B]/10 dark:divide-[#EBE5DC]/10">
                            @forelse($products as $product)
                                <tr class="transition hover:bg-[#EBE5DC]/60 dark:hover:bg-[#10241A]/50">
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <img src="{{ $product->image ? asset('storage/'. $product->image) : 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&q=80&w=200' }}"
                                            alt="{{ $product->name }}"
                                            class="h-12 w-12 rounded-xl object-cover">
                                    </td>
                                    <td class="px-4 py-3 text-sm font-bold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                        {{ $product->name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80">
                                        {{ $product->producer->name ?? 'Sin productor' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm font-bold text-[#FF6B35]">
                                        {{ number_format($product->price, 2) }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80">
                                        {{ $product->stock }} {{ $product->unit_type }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-xs font-bold uppercase tracking-wider">
                                        <div class="inline-flex items-center justify-end gap-3">
                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                                class="text-[#1B3B2B] underline-offset-4 transition hover:text-[#FF6B35] hover:underline dark:text-[#EBE5DC] dark:hover:text-[#FF6B35]">
                                                Editar
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline"
                                                onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-700 underline-offset-4 transition hover:text-red-900 hover:underline dark:text-red-400 dark:hover:text-red-300">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">
                                        No hay productos registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>