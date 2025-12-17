<x-layouts.app title="Crear Cliente">
    <div class="max-w-3xl mx-auto p-6">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-emerald-900 dark:text-emerald-500">Crear Cliente</h1>
            <p class="text-stone-500 mt-1">Registrar un nuevo cliente</p>
        </div>

        <div class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 p-6">
            <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
                x-data="{ 
                    total_compra: 0, 
                    puntos_reclamados: 0,
                    get puntos_acumulados() {
                        return (this.total_compra / 10).toFixed(2);
                    },
                    get total_puntos() {
                        return (this.puntos_acumulados - this.puntos_reclamados).toFixed(2);
                    }
                }">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">ID
                            Cliente</label>
                        <input type="text" name="id_cliente"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            required>
                    </div>
                    <div class="col-span-1">
                        <label
                            class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Nombre</label>
                        <input type="text" name="nombre"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Total Compra
                            (Bs.-)</label>
                        <input type="number" step="0.1" min="0" name="total_compra" x-model.number="total_compra"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Puntos
                            Acumulados (Automático)</label>
                        <input type="number" step="0.1" name="puntos_acumulados" x-bind:value="puntos_acumulados"
                            readonly
                            class="w-full py-3 px-4 rounded-lg border-stone-300 bg-stone-100 dark:border-stone-600 dark:bg-stone-800 text-stone-500 cursor-not-allowed transition-shadow shadow-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Puntos
                            Reclamados</label>
                        <input type="number" step="0.1" min="0" name="puntos_reclamados"
                            x-model.number="puntos_reclamados"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Total
                            Puntos (Automático)</label>
                        <input type="number" step="0.01" name="total_puntos" x-bind:value="total_puntos" readonly
                            class="w-full py-3 px-4 rounded-lg border-stone-300 bg-stone-100 dark:border-stone-600 dark:bg-stone-800 text-stone-500 cursor-not-allowed transition-shadow shadow-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Foto</label>
                    <input type="file" name="foto"
                        class="w-full px-4 py-3 border border-stone-300 dark:border-stone-600 rounded-lg bg-white dark:bg-stone-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>

                <div
                    class="pt-4 flex items-center justify-end gap-3 border-t border-stone-200 dark:border-stone-700 mt-6">
                    <a href="{{ route('customers.index') }}"
                        class="px-6 py-3 text-stone-600 hover:text-stone-800 bg-stone-100 hover:bg-stone-200 rounded-lg font-medium transition-colors">Cancelar</a>
                    <button type="submit"
                        class="bg-emerald-700 text-white px-8 py-3 rounded-lg hover:bg-emerald-800 transition-colors shadow-md font-medium">Guardar
                        Cliente</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>