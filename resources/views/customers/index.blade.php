<x-layouts.app title="Clientes">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <div
            class="flex justify-between items-center bg-white dark:bg-stone-800 p-4 rounded-lg shadow-sm border border-stone-200 dark:border-stone-700">
            <div>
                <h1 class="text-3xl font-bold text-emerald-900 dark:text-emerald-500">Clientes</h1>
                <p class="text-stone-500 dark:text-stone-400">Gestiona tus clientes fieles</p>
            </div>

            <form action="{{ route('customers.index') }}" method="GET" class="flex-1 max-w-md mx-6">
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-stone-500 dark:text-stone-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        oninput="let form = this.closest('form'); clearTimeout(form.timer); form.timer = setTimeout(() => { form.submit() }, 500);"
                        x-init="$el.focus(); $el.setSelectionRange($el.value.length, $el.value.length)"
                        class="block w-full p-3 ps-10 text-sm text-stone-900 border border-stone-300 rounded-lg bg-stone-50 focus:ring-emerald-500 focus:border-emerald-500 dark:bg-stone-700 dark:border-stone-600 dark:placeholder-stone-400 dark:text-white dark:focus:ring-emerald-500 dark:focus:border-emerald-500"
                        placeholder="Buscar por nombre o ID..." />
                </div>
            </form>

            <a href="{{ route('customers.create') }}"
                class="bg-emerald-700 text-white px-6 py-2.5 rounded-lg hover:bg-emerald-800 transition-colors shadow-md flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
                Crear Cliente
            </a>
        </div>

        <div
            class="overflow-hidden bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-emerald-800 text-white">
                        <th class="p-4 font-semibold tracking-wide">ID Cliente</th>
                        <th class="p-4 font-semibold tracking-wide">Foto</th>
                        <th class="p-4 font-semibold tracking-wide">Nombre</th>
                        <th class="p-4 font-semibold tracking-wide">Total Compra</th>
                        <th class="p-4 font-semibold tracking-wide">Puntos Acum.</th>
                        <th class="p-4 font-semibold tracking-wide">Puntos Rec.</th>
                        <th class="p-4 font-semibold tracking-wide">Total Puntos</th>

                        <th class="p-4 font-semibold tracking-wide text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-700">
                    @foreach($customers as $customer)
                        <tr class="hover:bg-emerald-50/50 dark:hover:bg-stone-700/50 transition-colors">
                            <td class="p-4 text-stone-700 dark:text-stone-300">{{ $customer->id_cliente }}</td>
                            <td class="p-4">
                                @if($customer->foto)
                                    <img src="{{ asset('storage/' . $customer->foto) }}" alt="Foto"
                                        class="h-10 w-10 object-cover rounded-full border-2 border-emerald-200 shadow-sm">
                                @else
                                    <div
                                        class="h-10 w-10 rounded-full bg-stone-200 dark:bg-stone-600 flex items-center justify-center text-stone-400 dark:text-stone-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="w-6 h-6">
                                            <path fill-rule="evenodd"
                                                d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="p-4 font-medium text-stone-900 dark:text-stone-100">{{ $customer->nombre }}</td>
                            <td class="p-4 text-stone-700 dark:text-stone-300">
                                {{ number_format($customer->total_compra, 2) }} Bs.-
                            </td>
                            <td class="p-4 text-emerald-700 dark:text-emerald-400 font-medium">
                                {{ $customer->puntos_acumulados }}
                            </td>
                            <td class="p-4 text-stone-600 dark:text-stone-400">{{ $customer->puntos_reclamados }}</td>
                            <td class="p-4 font-bold text-stone-800 dark:text-stone-200">{{ $customer->total_puntos }}</td>

                            <td class="p-4 flex gap-3 justify-end items-center">
                                <a href="{{ route('customers.edit', $customer) }}"
                                    class="text-emerald-600 hover:text-emerald-800 font-medium transition-colors">Editar</a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline"
                                    onsubmit="return confirm('¿Estás seguro de eliminar este cliente?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-rose-500 hover:text-rose-700 font-medium transition-colors">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($customers->isEmpty())
                        <tr>
                            <td colspan="8" class="p-8 text-center text-stone-500">
                                No se encontraron clientes. ¡Añade tu primer cliente!
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>