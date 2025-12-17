<x-layouts.app title="Productos">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <div
            class="flex justify-between items-center bg-white dark:bg-stone-800 p-4 rounded-lg shadow-sm border border-stone-200 dark:border-stone-700">
            <div>
                <h1 class="text-3xl font-bold text-emerald-900 dark:text-emerald-500">Productos</h1>
                <p class="text-stone-500 dark:text-stone-400">Gestiona tu inventario de productos</p>
            </div>
            <a href="{{ route('products.create') }}"
                class="bg-emerald-700 text-white px-6 py-2.5 rounded-lg hover:bg-emerald-800 transition-colors shadow-md flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Crear Producto
            </a>
        </div>

        <div
            class="overflow-hidden bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-emerald-800 text-white">
                        <th class="p-4 font-semibold tracking-wide">ID Producto</th>
                        <th class="p-4 font-semibold tracking-wide">Producto</th>
                        <th class="p-4 font-semibold tracking-wide">Precio Venta</th>
                        <th class="p-4 font-semibold tracking-wide">Precio Puntos</th>
                        <th class="p-4 font-semibold tracking-wide">Cantidad</th>
                        <th class="p-4 font-semibold tracking-wide text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-700">
                    @foreach($products as $product)
                        <tr class="hover:bg-emerald-50/50 dark:hover:bg-stone-700/50 transition-colors">
                            <td class="p-4 text-stone-700 dark:text-stone-300">{{ $product->id_producto }}</td>
                            <td class="p-4 font-medium text-stone-900 dark:text-stone-100">{{ $product->producto }}</td>
                            <td class="p-4 text-stone-700 dark:text-stone-300 font-mono">
                                ${{ number_format($product->precio_venta, 2) }}</td>
                            <td class="p-4 text-stone-700 dark:text-stone-300">{{ $product->precio_puntos }} pts</td>
                            <td class="p-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium {{ $product->cantidad > 10 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $product->cantidad }}
                                </span>
                            </td>
                            <td class="p-4 flex gap-3 justify-end items-center">
                                <a href="{{ route('products.edit', $product) }}"
                                    class="text-emerald-600 hover:text-emerald-800 font-medium transition-colors">Editar</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline"
                                    onsubmit="return confirm('¿Estás seguro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-rose-500 hover:text-rose-700 font-medium transition-colors">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($products->isEmpty())
                        <tr>
                            <td colspan="6" class="p-8 text-center text-stone-500">
                                No se encontraron productos. ¡Empieza creando uno!
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>