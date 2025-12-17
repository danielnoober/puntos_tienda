<x-layouts.app title="Crear Producto">
    <div class="max-w-3xl mx-auto p-6">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-emerald-900 dark:text-emerald-500">Crear Producto</h1>
            <p class="text-stone-500 mt-1">Añade un nuevo ítem a tu inventario</p>
        </div>

        <div class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 p-6">
            <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">ID
                            Producto</label>
                        <input type="text" name="id_producto"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            placeholder="ej., P-1001" required>
                    </div>
                    <div class="col-span-1">
                        <label
                            class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Producto</label>
                        <input type="text" name="producto"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            placeholder="Nombre del Producto" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Precio Venta
                            ($)</label>
                        <input type="number" step="0.01" name="precio_venta"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            placeholder="0.00" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Precio
                            Puntos</label>
                        <input type="number" name="precio_puntos"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            placeholder="0" required>
                    </div>
                    <div>
                        <label
                            class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Cantidad</label>
                        <input type="number" name="cantidad"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            placeholder="0" required>
                    </div>
                </div>

                <div
                    class="pt-4 flex items-center justify-end gap-3 border-t border-stone-200 dark:border-stone-700 mt-6">
                    <a href="{{ route('products.index') }}"
                        class="px-6 py-3 text-stone-600 hover:text-stone-800 bg-stone-100 hover:bg-stone-200 rounded-lg font-medium transition-colors">Cancelar</a>
                    <button type="submit"
                        class="bg-emerald-700 text-white px-8 py-3 rounded-lg hover:bg-emerald-800 transition-colors shadow-md font-medium">Guardar
                        Producto</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>