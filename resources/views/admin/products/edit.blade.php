<x-app-layout>
    <x-slot name="header">
        <h2 class="text-center text-2xl font-bold leading-tight tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] sm:text-3xl md:text-4xl">
            {{ __('Editar Producto: ') . $product->name }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#EBE5DC] py-12 dark:bg-[#10241A]">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-[#1B3B2B]/10 bg-[#f6f2ec] p-6 shadow-sm dark:border-[#EBE5DC]/10 dark:bg-[#1B3B2B] sm:p-8">

                <!-- Errores de validación -->
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-400/50 bg-red-100/90 p-4 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-950/60 dark:text-red-200">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- SELECCIONAR PRODUCTOR -->
                    <div>
                        <label for="user_id" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                            Asignar a Productor:
                        </label>
                        <select id="user_id" name="user_id" required
                            class="mt-1.5 block w-full rounded-xl border border-[#1B3B2B]/20 bg-[#EBE5DC]/60 px-4 py-2.5 text-sm text-[#1B3B2B] shadow-sm outline-none transition focus:border-[#FF6B35] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#FF6B35]">
                            <option value="">-- Selecciona un productor --</option>
                            @foreach($producers as $producer)
                                <option value="{{ $producer->id }}" {{ (old('user_id', $product->user_id) == $producer->id) ? 'selected' : '' }}>
                                    {{ $producer->name }} ({{ $producer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nombre del producto -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                            Nombre del Producto:
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                            class="mt-1.5 block w-full rounded-xl border border-[#1B3B2B]/20 bg-[#EBE5DC]/60 px-4 py-2.5 text-sm text-[#1B3B2B] placeholder-[#1B3B2B]/40 shadow-sm outline-none transition focus:border-[#FF6B35] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/40 dark:focus:border-[#FF6B35]">
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                            Descripción:
                        </label>
                        <textarea id="description" name="description" rows="3"
                            class="mt-1.5 block w-full rounded-xl border border-[#1B3B2B]/20 bg-[#EBE5DC]/60 px-4 py-2.5 text-sm text-[#1B3B2B] placeholder-[#1B3B2B]/40 shadow-sm outline-none transition focus:border-[#FF6B35] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/40 dark:focus:border-[#FF6B35]">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <!-- Precio -->
                        <div>
                            <label for="price" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                Precio (€):
                            </label>
                            <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required
                                class="mt-1.5 block w-full rounded-xl border border-[#1B3B2B]/20 bg-[#EBE5DC]/60 px-4 py-2.5 text-sm text-[#1B3B2B] placeholder-[#1B3B2B]/40 shadow-sm outline-none transition focus:border-[#FF6B35] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/40 dark:focus:border-[#FF6B35]">
                        </div>

                        <!-- Stock -->
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                Stock / Cantidad:
                            </label>
                            <input id="stock" type="number" step="0.01" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required
                                class="mt-1.5 block w-full rounded-xl border border-[#1B3B2B]/20 bg-[#EBE5DC]/60 px-4 py-2.5 text-sm text-[#1B3B2B] placeholder-[#1B3B2B]/40 shadow-sm outline-none transition focus:border-[#FF6B35] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/40 dark:focus:border-[#FF6B35]">
                        </div>

                        <!-- Tipo de Unidad -->
                        <div>
                            <label for="unit_type" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                Tipo de Unidad (ej. kg, ud):
                            </label>
                            <input id="unit_type" type="text" name="unit_type" value="{{ old('unit_type', $product->unit_type) }}" required
                                class="mt-1.5 block w-full rounded-xl border border-[#1B3B2B]/20 bg-[#EBE5DC]/60 px-4 py-2.5 text-sm text-[#1B3B2B] placeholder-[#1B3B2B]/40 shadow-sm outline-none transition focus:border-[#FF6B35] focus:ring-0 dark:border-[#EBE5DC]/20 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:placeholder-[#EBE5DC]/40 dark:focus:border-[#FF6B35]">
                        </div>
                    </div>

                    <!-- Imagen actual y nueva -->
                    <div class="space-y-3">
                        <div>
                            <span class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                Imagen Actual:
                            </span>
                            @if($product->image)
                                <div class="mt-2 inline-block">
                                    <img src="{{ asset('storage/'. $product->image) }}" alt="{{ $product->name }}"
                                        class="h-24 w-24 rounded-2xl border border-[#1B3B2B]/15 object-cover shadow-sm dark:border-[#EBE5DC]/15">
                                </div>
                            @else
                                <p class="mt-1.5 text-xs italic text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70">
                                    Sin imagen asignada.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                Cambiar Imagen (opcional):
                            </label>
                            <input id="image" type="file" name="image" accept="image/*"
                                class="mt-1.5 block w-full text-sm text-[#1B3B2B]/80 file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-[#1B3B2B] file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-wider file:text-[#EBE5DC] hover:file:bg-[#10241A] dark:text-[#EBE5DC]/80 dark:file:bg-[#EBE5DC] dark:file:text-[#10241A] dark:hover:file:bg-[#dcd4c8]">
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#1B3B2B]/10 pt-6 dark:border-[#EBE5DC]/10">
                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center justify-center rounded-full border border-[#1B3B2B]/25 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#1B3B2B] transition hover:bg-[#1B3B2B]/10 dark:border-[#EBE5DC]/25 dark:text-[#EBE5DC] dark:hover:bg-[#EBE5DC]/10">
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