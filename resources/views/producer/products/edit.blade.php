<x-app-layout>
    <x-slot name="header">
        <h2
            class="px-12 text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:px-0 sm:text-3xl md:text-4xl">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 dark:bg-[#0B1912]">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div
                class="overflow-hidden rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-6 shadow-sm dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">

                <form action="{{ route('producer.products.update', $product) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            Nombre del Producto
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}"
                            required
                            class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">
                        @error('name')
                            <span class="mt-1 block text-xs font-semibold text-red-700 dark:text-red-400">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="description" class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            Descripción
                        </label>
                        <textarea id="description" name="description" rows="3"
                            class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span class="mt-1 block text-xs font-semibold text-red-700 dark:text-red-400">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Precio y Stock -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="price" class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                Precio (€)
                            </label>
                            <input id="price" type="number" step="0.01" name="price"
                                value="{{ old('price', $product->price) }}" required
                                class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">
                            @error('price')
                                <span class="mt-1 block text-xs font-semibold text-red-700 dark:text-red-400">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div>
                            <label for="stock" class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                                Stock disponible
                            </label>
                            <input id="stock" type="number" step="0.01" name="stock"
                                value="{{ old('stock', $product->stock) }}" required
                                class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">
                            @error('stock')
                                <span class="mt-1 block text-xs font-semibold text-red-700 dark:text-red-400">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Tipo de Unidad -->
                    <div>
                        <label for="unit_type" class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            Tipo de Unidad de Venta
                        </label>
                        <select id="unit_type" name="unit_type"
                            class="mt-1.5 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 px-4 py-2.5 text-sm text-[#10241A] shadow-sm outline-none transition focus:border-[#d94e1f] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#0E2017] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">
                            <option value="kg" @selected(old('unit_type', $product->unit_type) == 'kg')>Kilogramos (kg)</option>
                            <option value="unidad" @selected(old('unit_type', $product->unit_type) == 'unidad')>Unidad (ud)</option>
                            <option value="docena" @selected(old('unit_type', $product->unit_type) == 'docena')>Docena</option>
                            <option value="litro" @selected(old('unit_type', $product->unit_type) == 'litro')>Litros (L)</option>
                        </select>
                        @error('unit_type')
                            <span class="mt-1 block text-xs font-semibold text-red-700 dark:text-red-400">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Casilla para subir la imagen del producto -->
                    <div>
                        <label for="image" class="block text-sm font-bold text-[#10241A] dark:text-[#EBE5DC]">
                            Imagen del Producto:
                        </label>
                        @if ($product->image)
                            <div class="mt-2 mb-3 flex items-center gap-3">
                                <img src="{{ asset('storage/'. $product->image) }}" alt="{{ $product->name }}"
                                    class="h-14 w-14 rounded-xl border border-[#10241A]/20 object-cover dark:border-[#EBE5DC]/15">
                                <span class="text-xs font-medium text-[#1B3B2B]/80 dark:text-[#EBE5DC]/75">
                                    Imagen actual del producto
                                </span>
                            </div>
                        @endif
                        <input id="image" type="file" name="image" accept="image/*"
                            class="mt-1.5 block w-full text-sm text-[#1B3B2B]/85 file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-[#1B3B2B] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-wider file:text-[#EBE5DC] hover:file:bg-[#10241A] dark:text-[#EBE5DC]/80 dark:file:bg-[#EBE5DC] dark:file:text-[#10241A] dark:hover:file:bg-[#dcd4c8]">
                        <p class="mt-1.5 text-xs text-[#1B3B2B]/75 dark:text-[#EBE5DC]/70">
                            Sube una imagen en formato JPG, PNG o WebP.
                        </p>
                        @error('image')
                            <span class="mt-1 block text-xs font-semibold text-red-700 dark:text-red-400">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div
                        class="flex flex-wrap items-center justify-end gap-3 border-t border-[#10241A]/20 pt-6 dark:border-[#EBE5DC]/15">
                        <a href="{{ route('producer.products.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#10241A]/30 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#10241A] transition hover:bg-[#EAE2D3] dark:border-[#EBE5DC]/25 dark:text-[#EBE5DC] dark:hover:bg-[#0E2017]">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-full bg-[#FF6B35] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
                            Actualizar Producto
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>