<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:grid sm:grid-cols-[1fr_auto_1fr] sm:items-center">
    <!-- Espaciador izquierdo para equilibrar la columna derecha -->
    <div class="hidden sm:block"></div>

    <h2
        class="min-w-0 text-center text-2xl font-bold leading-tight tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] sm:px-4 sm:text-3xl md:text-4xl">
        {{ __('Panel de Administración') }}
    </h2>

    <!-- Enlace rápido para gestionar los productos globalmente -->
    <div class="flex shrink-0 justify-center sm:justify-end">
        <a href="{{ route('admin.products.index') }}"
            class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full bg-[#FF6B35] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#e55a28]">
            🍆 Gestionar Productos
        </a>
    </div>
</div>
    </x-slot>

    <div class="py-10 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div
                    class="p-4 bg-white/80 dark:bg-[#1B3B2B] border border-[#2E6F40] dark:border-[#8FB996] text-[#1B3B2B] dark:text-[#EBE5DC] rounded-2xl text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    class="p-4 bg-white/80 dark:bg-[#1B3B2B] border border-red-500 dark:border-red-400 text-red-700 dark:text-red-300 rounded-2xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <!-- BLOQUE 1: USUARIOS PENDIENTES DE APROBACIÓN -->
            <div
                class="bg-white/80 dark:bg-[#1B3B2B]/80 overflow-hidden shadow-sm rounded-3xl p-6 border border-[#1B3B2B]/15 dark:border-[#EBE5DC]/15 border-l-4 border-l-[#FF6B35]">
                <h3 class="text-lg font-extrabold uppercase tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] mb-4">
                    ⏳ Usuarios esperando aprobación ({{ $pendingUsers->count() }})
                </h3>

                @if ($pendingUsers->isEmpty())
                    <p class="text-sm text-[#1B3B2B]/75 dark:text-[#EBE5DC]/75">No hay solicitudes de registro
                        pendientes en este
                        momento.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#1B3B2B]/15 dark:divide-[#EBE5DC]/15">
                            <thead>
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Nombre</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Correo</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Rol solicitado</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1B3B2B]/10 dark:divide-[#EBE5DC]/10">
                                @foreach ($pendingUsers as $user)
                                    <tr class="hover:bg-[#EBE5DC]/50 dark:hover:bg-[#10241A]/40 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                            {{ $user->name }}</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80">
                                            {{ $user->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $user->role === 'producer' ? 'bg-[#FF6B35]/15 text-[#FF6B35]' : 'bg-[#2E6F40]/15 text-[#1B3B2B] dark:text-[#8FB996]' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center px-4 py-1.5 bg-[#2E6F40] hover:bg-[#235631] text-white font-bold text-xs uppercase tracking-wider rounded-full transition">
                                                    Aprobar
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

            <!-- BLOQUE 2: LISTADO GENERAL DE USUARIOS (Con opción de borrado seguro) -->
            <div
                class="bg-white/80 dark:bg-[#1B3B2B]/80 overflow-hidden shadow-sm rounded-3xl p-6 border border-[#1B3B2B]/15 dark:border-[#EBE5DC]/15">
                <h3 class="text-lg font-extrabold uppercase tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] mb-4">
                    👤 Listado General de Usuarios ({{ $users->count() }})
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#1B3B2B]/15 dark:divide-[#EBE5DC]/15">
                        <thead>
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                    Nombre</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                    Correo</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                    Teléfono</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                    Rol</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                    Estado</th>
                                <th
                                    class="px-6 py-3 text-right text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                    Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1B3B2B]/10 dark:divide-[#EBE5DC]/10">
                            @foreach ($users as $user)
                                <tr class="hover:bg-[#EBE5DC]/50 dark:hover:bg-[#10241A]/40 transition-colors">
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                        {{ $user->name }}</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80">
                                        {{ $user->email }}</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#1B3B2B] dark:text-[#8FB996]">
                                        {{ $user->phone ?? 'No especificado' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-[#1B3B2B]/10 dark:bg-[#10241A] text-[#1B3B2B] dark:text-[#EBE5DC]">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($user->is_active)
                                            <span
                                                class="px-2.5 py-0.5 inline-flex text-xs font-bold rounded-full bg-[#2E6F40]/15 text-[#2E6F40] dark:text-[#8FB996]">Activo</span>
                                        @else
                                            <span
                                                class="px-2.5 py-0.5 inline-flex text-xs font-bold rounded-full bg-[#FF6B35]/15 text-[#FF6B35]">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex items-center justify-end gap-3">
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="text-[#1B3B2B] dark:text-[#8FB996] hover:text-[#FF6B35] dark:hover:text-[#FF6B35] uppercase text-xs font-bold transition">
                                                Editar
                                            </a>

                                            <!-- No permitimos que el admin se borre a sí mismo -->
                                            @if (auth()->id() !== $user->id)
                                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                    method="POST" class="inline"
                                                    onsubmit="return confirm('¿Estás seguro de eliminar a este usuario? Si es productor, se borrarán todos sus productos e imágenes.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-xs font-bold uppercase transition">
                                                        🗑️ Eliminar
                                                    </button>
                                                </form>
                                            @else
                                                <span
                                                    class="text-[#1B3B2B]/50 dark:text-[#EBE5DC]/50 text-xs italic">Cuenta
                                                    actual</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- BLOQUE 3: SUSCRIPCIONES (AVISOS Y TALLERES) -->
            <div
                class="bg-white/80 dark:bg-[#1B3B2B]/80 overflow-hidden shadow-sm rounded-3xl p-6 border border-[#1B3B2B]/15 dark:border-[#EBE5DC]/15">
                <h3 class="text-lg font-extrabold uppercase tracking-tight text-[#1B3B2B] dark:text-[#EBE5DC] mb-4">
                    📧 Solicitudes de Suscripción ({{ $subscribers->count() }})
                </h3>

                @if ($subscribers->isEmpty())
                    <p class="text-sm text-[#1B3B2B]/75 dark:text-[#EBE5DC]/75">No hay correos suscritos ni pendientes
                        por ahora.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#1B3B2B]/15 dark:divide-[#EBE5DC]/15">
                            <thead>
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Correo</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Fecha</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Estado</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-bold text-[#1B3B2B]/70 dark:text-[#EBE5DC]/70 uppercase tracking-wider">
                                        Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1B3B2B]/10 dark:divide-[#EBE5DC]/10">
                                @foreach ($subscribers as $subscriber)
                                    <tr class="hover:bg-[#EBE5DC]/50 dark:hover:bg-[#10241A]/40 transition-colors">
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#1B3B2B] dark:text-[#EBE5DC]">
                                            {{ $subscriber->email }}</td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm text-[#1B3B2B]/80 dark:text-[#EBE5DC]/80">
                                            {{ $subscriber->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if ($subscriber->status === 'pending')
                                                <span
                                                    class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-[#FF6B35]/15 text-[#FF6B35]">
                                                    Pendiente
                                                </span>
                                            @else
                                                <span
                                                    class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-[#2E6F40]/15 text-[#2E6F40] dark:text-[#8FB996]">
                                                    Aprobado
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="inline-flex items-center justify-end gap-3">
                                                @if ($subscriber->status === 'pending')
                                                    <form
                                                        action="{{ route('admin.subscribers.approve', $subscriber) }}"
                                                        method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="inline-flex items-center px-4 py-1.5 bg-[#2E6F40] hover:bg-[#235631] text-white font-bold text-xs uppercase tracking-wider rounded-full transition">
                                                            Dar visto bueno
                                                        </button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('admin.subscribers.destroy', $subscriber) }}"
                                                    method="POST" class="inline"
                                                    onsubmit="return confirm('¿Eliminar este correo de la lista?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-xs font-bold uppercase transition">
                                                        🗑️ Eliminar
                                                    </button>
                                                </form>
                                            </div>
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
