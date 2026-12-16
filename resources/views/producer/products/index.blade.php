<x-app-layout>
    <x-slot name="header">
        <div class="relative flex flex-col items-center justify-center gap-3 sm:flex-row">
            <h2
                class="px-4 text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:px-36 sm:text-3xl md:text-4xl">
                {{ __('Mis Productos') }}
            </h2>
            <a href="{{ route('producer.products.create') }}"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#FF6B35] px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28] sm:absolute sm:right-0">
                <span>+ Nuevo Producto</span>
            </a>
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

            <div
                class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">
                @if ($products->isEmpty())
                    <p class="py-6 text-center text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/80">
                        Aún no has registrado ningún producto. ¡Empieza creando uno!
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#10241A]/20 text-left dark:divide-[#EBE5DC]/15">
                            <thead>
                                <tr>
                                    <th
                                        class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Imagen
                                    </th>
                                    <th
                                        class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Nombre
                                    </th>
                                    <th
                                        class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Precio
                                    </th>
                                    <th
                                        class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Stock
                                    </th>
                                    <th
                                        class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Unidad
                                    </th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#10241A]/15 text-sm dark:divide-[#EBE5DC]/10">
                                @foreach ($products as $product)
                                    <tr class="transition hover:bg-[#EAE2D3]/70 dark:hover:bg-[#0E2017]/60">
                                        <td class="whitespace-nowrap px-4 py-3.5">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/'. $product->image) }}" alt="{{ $product->name }}"
                                                    class="h-12 w-12 rounded-xl border border-[#10241A]/20 object-cover dark:border-[#EBE5DC]/15">
                                            @else
                                                <span
                                                    class="text-xs italic text-[#1B3B2B]/60 dark:text-[#EBE5DC]/50">Sin foto</span>
                                            @endif
                                        </td>
                                        <td
                                            class="whitespace-nowrap px-6 py-3.5 font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                            {{ $product->name }}
                                        </td>
                                        <td
                                            class="whitespace-nowrap px-6 py-3.5 font-bold text-[#d94e1f] dark:text-[#FF6B35]">
                                            {{ number_format($product->price, 2) }} €
                                        </td>
                                        <td
                                            class="whitespace-nowrap px-6 py-3.5 text-[#1B3B2B]/85 dark:text-[#EBE5DC]/85">
                                            {{ $product->stock }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5">
                                            <span
                                                class="inline-flex items-center rounded-full border border-[#10241A]/15 bg-[#EAE2D3] px-2.5 py-1 text-xs font-bold uppercase text-[#10241A] dark:border-[#EBE5DC]/15 dark:bg-[#0E2017] dark:text-[#EBE5DC]">
                                                {{ $product->unit_type }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5 text-right text-sm font-bold">
                                            <a href="{{ route('producer.products.edit', $product) }}"
                                                class="mr-3 text-[#1B3B2B] underline-offset-4 transition hover:text-[#d94e1f] hover:underline dark:text-[#EBE5DC] dark:hover:text-[#FF6B35]">
                                                Editar
                                            </a>
                                            <form action="{{ route('producer.products.destroy', $product) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-700 underline-offset-4 transition hover:text-red-900 hover:underline dark:text-red-400 dark:hover:text-red-300"
                                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>