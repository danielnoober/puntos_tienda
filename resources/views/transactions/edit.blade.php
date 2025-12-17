<x-layouts.app title="Editar Transacción">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        <div
            class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 p-6 max-w-2xl mx-auto w-full">
            <h2
                class="text-xl font-bold text-emerald-900 dark:text-emerald-500 mb-6 border-b border-stone-200 dark:border-stone-700 pb-2">
                Editar Transacción #{{ $transaction->id }}
            </h2>

            <!-- Info Alert -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-800 dark:text-blue-300">
                    <strong>Nota:</strong> Al editar el monto de compra, el sistema recalculará automáticamente los
                    puntos acumulados y el saldo del cliente.
                </p>
                @if($transaction->puntos_reclamados > 0)
                    <p class="text-sm text-amber-800 dark:text-amber-300 mt-2 font-bold">
                        Esta transacción es un canje de puntos. No se permite editar el monto de compra, solo eliminarla
                        para revertir el canje.
                    </p>
                @endif
            </div>

            <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Cliente</label>
                    <input type="text" value="{{ $customer->nombre }} ({{ $customer->id_cliente }})" disabled
                        class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 text-stone-500 bg-stone-100 cursor-not-allowed">
                </div>

                @if($transaction->compra > 0)
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Monto Compra
                            ($)</label>
                        <input type="number" step="0.01" min="0" name="compra"
                            value="{{ old('compra', $transaction->compra) }}"
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 shadow-sm"
                            required>
                    </div>
                @else
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Regalo
                            Canjeado</label>
                        <input type="text"
                            value="{{ $transaction->product ? $transaction->product->producto : 'Producto Eliminado' }}"
                            disabled
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 text-stone-500 bg-stone-100 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Puntos
                            Gastados</label>
                        <input type="text" value="{{ $transaction->puntos_reclamados }}" disabled
                            class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 text-stone-500 bg-stone-100 cursor-not-allowed">
                    </div>
                @endif

                <div class="flex gap-4 pt-4">
                    <button type="submit"
                        class="flex-1 bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700 transition-colors shadow-md font-bold"
                        {{ $transaction->puntos_reclamados > 0 ? 'disabled style=opacity:0.5;cursor:not-allowed' : '' }}>
                        Guardar Cambios
                    </button>
                    <a href="{{ route('transactions.index', ['search_customer' => $customer->id_cliente]) }}"
                        class="flex-1 bg-white dark:bg-stone-800 text-stone-700 dark:text-stone-300 px-6 py-3 rounded-lg border border-stone-300 dark:border-stone-600 hover:bg-stone-50 dark:hover:bg-stone-700 transition-colors text-center font-bold">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>