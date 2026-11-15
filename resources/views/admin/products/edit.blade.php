<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Producto: ') . $product->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Errores de validación -->
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- SELECCIONAR PRODUCTOR -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Asignar a Productor:</label>
                        <select name="user_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del Producto:</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Descripción:</label>
                        <textarea name="description" rows="3" 
                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Precio -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Precio (€):</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">
                        </div>

                        <!-- Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stock / Cantidad:</label>
                            <input type="number" step="0.01" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">
                        </div>

                        <!-- Tipo de Unidad -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de Unidad (ej. kg, ud):</label>
                            <input type="text" name="unit_type" value="{{ old('unit_type', $product->unit_type) }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">
                        </div>
                    </div>

                    <!-- Imagen actual y nueva -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Imagen Actual:</label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded-md border">
                            </div>
                        @else
                            <p class="text-xs text-gray-500 mb-2 italic">Sin imagen asignada.</p>
                        @endif

                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cambiar Imagen (opcional):</label>
                        <input type="file" name="image" accept="image/*" 
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end gap-2 pt-4">
                        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-500">
                            Cancelar
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-indigo-500">
                            Actualizar Producto
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>