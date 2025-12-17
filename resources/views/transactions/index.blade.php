<x-layouts.app title="Registrar Compra">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6" x-data="{ 
            selectedProduct: null,
            products: {{ Js::from($products) }},
            showConfirmModal: false,
            showSuccessModal: {{ session('redemption_success') ? 'true' : 'false' }},
            
            get canRedeem() {
                if (!{{ $customer ? 'true' : 'false' }} || !this.selectedProduct) return false;
                const product = this.products.find(p => p.id == this.selectedProduct);
                return product && {{ $customer ? $customer->total_puntos : 0 }} >= product.precio_puntos;
            },

            get pointsNeeded() {
                if (!this.selectedProduct) return 0;
                const product = this.products.find(p => p.id == this.selectedProduct);
                return product ? product.precio_puntos : 0;
            },

            get selectedProductName() {
                if (!this.selectedProduct) return '';
                const product = this.products.find(p => p.id == this.selectedProduct);
                return product ? product.producto : '';
            }
        }">

        <div
            class="flex justify-between items-center bg-white dark:bg-stone-800 p-4 rounded-lg shadow-sm border border-stone-200 dark:border-stone-700">
            <div>
                <h1 class="text-3xl font-bold text-emerald-900 dark:text-emerald-500">Registrar Compra</h1>
                <p class="text-stone-500 dark:text-stone-400">Busca un cliente para registrar compras o canjes</p>
            </div>
        </div>

        <!-- Search & Quick Purchase Toolbar -->
        <div
            class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 p-6 flex flex-col md:flex-row gap-4 items-end">
            <!-- Search Form -->
            <form action="{{ route('transactions.index') }}" method="GET" class="flex-1 w-full" id="search-form">
                <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Buscar
                    Cliente</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-stone-500 dark:text-stone-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" name="search_customer" id="search_customer_input"
                        value="{{ request('search_customer') }}"
                        oninput="let form = this.closest('form'); clearTimeout(form.timer); form.timer = setTimeout(() => { form.submit() }, 500);"
                        x-init="$el.focus(); $el.setSelectionRange($el.value.length, $el.value.length)"
                        class="block w-full py-3 ps-10 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                        placeholder="ID Cliente o Nombre...">
                </div>
            </form>

            <!-- Quick Purchase Form (Money) -->
            <form action="{{ route('transactions.store') }}" method="POST" class="flex-1 w-full flex items-end gap-2"
                onsubmit="document.getElementById('hidden_customer_identifier').value = document.getElementById('search_customer_input').value">
                @csrf
                <input type="hidden" name="customer_identifier" id="hidden_customer_identifier">
                <div class="w-48">
                    <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Registrar Compra
                        (Bs.-)</label>
                    <input type="number" step="0.01" min="0" name="compra"
                        class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm"
                        placeholder="Monto" required>
                </div>
                <button type="submit"
                    class="flex-1 bg-emerald-700 text-white px-6 py-3 rounded-lg hover:bg-emerald-800 transition-colors shadow-md font-medium shrink-0">
                    Registrar Compra
                </button>
            </form>
        </div>

        @if(request('search_customer') && !$customer)
            <div
                class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6 flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 text-red-600 dark:text-red-400">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                <div>
                    <h3 class="text-red-800 dark:text-red-300 font-bold">Cliente no encontrado</h3>
                    <p class="text-red-600 dark:text-red-400 text-sm">No se encontró ningún cliente con el ID o Nombre
                        ingresado.</p>
                </div>
            </div>
        @endif

        @if($customer)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Customer Details & Redeem Form -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Customer Card -->
                    <div
                        class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 p-6">
                        <h2 class="text-xl font-bold text-emerald-900 dark:text-emerald-500 mb-4">Cliente</h2>
                        <div class="flex items-center gap-4 mb-4">
                            @if($customer->foto)
                                <img src="{{ asset('storage/' . $customer->foto) }}"
                                    class="w-16 h-16 rounded-full object-cover border-2 border-emerald-500">
                            @else
                                <div
                                    class="w-16 h-16 rounded-full bg-stone-200 flex items-center justify-center text-stone-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="w-8 h-8">
                                        <path fill-rule="evenodd"
                                            d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <h3 class="font-bold text-lg text-stone-900 dark:text-stone-100">{{ $customer->nombre }}
                                </h3>
                                <p class="text-stone-500 dark:text-stone-400 text-sm">{{ $customer->id_cliente }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-stone-600 dark:text-stone-400">Total Comprado:</span>
                                <span
                                    class="font-bold text-stone-900 dark:text-stone-200">${{ number_format($customer->total_compra, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-600 dark:text-stone-400">Puntos Acumulados:</span>
                                <span class="font-bold text-stone-900 dark:text-stone-200">{{ $customer->puntos_acumulados }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-600 dark:text-stone-400">Puntos Reclamados:</span>
                                <span class="font-bold text-red-600 dark:text-red-400">{{ $customer->puntos_reclamados }}</span>
                            </div>
                            <div class="flex justify-between border-t border-stone-100 dark:border-stone-700 pt-2 mt-2">
                                <span class="text-stone-600 dark:text-stone-400 font-bold">Puntos Disponibles:</span>
                                <span
                                    class="font-bold text-emerald-600 dark:text-emerald-400 text-lg">{{ $customer->total_puntos }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- REFACTORED: Redeem Gift Form -->
                    <div
                        class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 p-6">
                        <h2 class="text-xl font-bold text-emerald-900 dark:text-emerald-500 mb-4">Reclamar Regalo</h2>
                        <!-- Simplified Form: Triggers Modal via click, doesn't submit directly -->
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Seleccionar
                                    Regalo</label>
                                <select x-model="selectedProduct"
                                    class="w-full py-3 px-4 rounded-lg border-stone-300 dark:border-stone-600 dark:bg-stone-900 focus:ring-emerald-500 focus:border-emerald-500 transition-shadow shadow-sm text-stone-700 dark:text-stone-300">
                                    <option value="">Seleccionar...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->producto }} ({{ $product->precio_puntos }} pts) - Stock:
                                            {{ $product->cantidad }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="button" @click="showConfirmModal = true" :disabled="!selectedProduct"
                                class="w-full bg-amber-600 text-white px-6 py-3 rounded-lg hover:bg-amber-700 transition-colors shadow-md font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                                Reclamar Regalo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- History Table -->
                <div class="lg:col-span-2">
                    <div
                        class="bg-white dark:bg-stone-800 rounded-xl shadow-md border border-stone-200 dark:border-stone-700 overflow-hidden">
                        <div class="p-4 bg-emerald-800 text-white">
                            <h2 class="text-lg font-bold">Historial de Transacciones</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-stone-100 dark:bg-stone-900 text-stone-600 dark:text-stone-300 border-b border-stone-200 dark:border-stone-700">
                                        <th class="p-4 font-semibold">Fecha</th>
                                        <th class="p-4 font-semibold">Compra</th>
                                        <th class="p-4 font-semibold">Puntos Canjeados</th>
                                        <th class="p-4 font-semibold">Regalo</th>
                                        <th class="p-4 font-semibold text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200 dark:divide-stone-700">
                                    @foreach($transactions as $transaction)
                                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-700/50 group">
                                            <td class="p-4 text-stone-600 dark:text-stone-400 text-sm">
                                                {{ $transaction->fecha->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="p-4 font-bold text-stone-900 dark:text-stone-100">
                                                ${{ number_format($transaction->compra, 2) }}</td>
                                            <td class="p-4 text-emerald-600 dark:text-emerald-400 font-medium">
                                                {{ $transaction->puntos_reclamados > 0 ? '-' . $transaction->puntos_reclamados : '-' }}
                                            </td>
                                            <td class="p-4 text-stone-700 dark:text-stone-300">
                                                {{ $transaction->product ? $transaction->product->producto : '-' }}
                                            </td>
                                            <td class="p-4 text-right flex justify-end gap-2 opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity">
                                                @if($transaction->compra > 0)
                                                    <a href="{{ route('transactions.edit', $transaction) }}" class="text-stone-500 hover:text-emerald-600 p-1" title="Editar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                        </svg>
                                                    </a>
                                                @endif
                                                
                                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta transacción? Se revertirán los puntos y saldos automáticos.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-stone-500 hover:text-red-600 p-1" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456-1.993 1.964.072M2.5 4.635l1.964-.072m0 0L5.35 15.66m10.9-10.97L13.722 2.238a2.25 2.25 0 0 0-4.444 0L6.873 4.69" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if(count($transactions) === 0)
                                        <tr>
                                            <td colspan="5" class="p-8 text-center text-stone-500">No hay transacciones registradas.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <div class="p-4 border-t border-stone-200 dark:border-stone-700">
                                {{ $transactions->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONFIRMATION MODAL -->
            <div x-show="showConfirmModal" class="relative z-50" aria-labelledby="modal-title" role="dialog"
                aria-modal="true" style="display: none;">
                <div class="fixed inset-0 bg-stone-900/75 transition-opacity" @click="showConfirmModal = false"></div>
                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                        <div
                            class="relative transform overflow-hidden rounded-lg bg-white dark:bg-stone-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-stone-200 dark:border-stone-700">
                            <div class="bg-white dark:bg-stone-800 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                <template x-if="canRedeem">
                                    <div class="text-center">
                                        <div
                                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 mb-4">
                                            <svg class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-stone-900 dark:text-stone-100 mb-2">Confirmar
                                            Canje</h3>
                                        <p class="text-stone-500 mb-4">
                                            ¿Estás seguro de que deseas reclamar <strong><span
                                                    x-text="selectedProductName"></span></strong> por <strong><span
                                                    x-text="pointsNeeded"></span></strong> puntos?
                                        </p>
                                    </div>
                                </template>

                                <template x-if="!canRedeem">
                                    <div class="text-center">
                                        <div
                                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 mb-4">
                                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-red-600 mb-2">Puntos Insuficientes</h3>
                                        <p class="text-stone-500 mb-4">
                                            El cliente no tiene suficientes puntos para reclamar <strong><span
                                                    x-text="selectedProductName"></span></strong>.
                                        </p>
                                        <p class="font-bold text-stone-700 dark:text-stone-300">
                                            Puntos necesarios: <span x-text="pointsNeeded"></span>
                                        </p>
                                    </div>
                                </template>
                            </div>

                            <div class="bg-stone-50 dark:bg-stone-900 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                <template x-if="canRedeem">
                                    <form action="{{ route('transactions.store') }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        <input type="hidden" name="customer_id"
                                            value="{{ $customer ? $customer->id : '' }}">
                                        <input type="hidden" name="product_id" x-bind:value="selectedProduct">

                                        <button type="submit"
                                            class="inline-flex w-full justify-center rounded-md bg-amber-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 sm:ml-3 sm:w-auto">
                                            Confirmar
                                        </button>
                                    </form>
                                </template>
                                <button @click="showConfirmModal = false" type="button"
                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white dark:bg-stone-800 px-3 py-2 text-sm font-semibold text-stone-900 dark:text-stone-300 shadow-sm ring-1 ring-inset ring-stone-300 dark:ring-stone-600 hover:bg-stone-50 dark:hover:bg-stone-700 sm:mt-0 sm:w-auto">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUCCESS DETAIL MODAL -->
            @if(session('redemption_success'))
                <div x-show="showSuccessModal" class="relative z-50" aria-labelledby="modal-title" role="dialog"
                    aria-modal="true">
                    <div class="fixed inset-0 bg-stone-900/75 transition-opacity" @click="showSuccessModal = false"></div>
                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                            <div
                                class="relative transform overflow-hidden rounded-lg bg-white dark:bg-stone-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border-2 border-emerald-500">
                                <div class="bg-white dark:bg-stone-800 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 text-center">
                                    <div
                                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 mb-4">
                                        <svg class="h-10 w-10 text-emerald-600" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-bold text-emerald-700 mb-2">¡Canje Exitoso!</h3>
                                    <p class="text-lg text-stone-600 dark:text-stone-300 mb-4">
                                        El cliente <span
                                            class="font-bold text-stone-900 dark:text-white">{{ $customer ? $customer->nombre : '' }}</span>
                                        reclamó el regalo:
                                    </p>
                                    <div class="bg-stone-100 dark:bg-stone-900 p-4 rounded-lg mb-4">
                                        <p class="text-xl font-bold text-emerald-800 dark:text-emerald-400">
                                            {{ session('redemption_success')['product'] }}</p>
                                        <p class="text-stone-500 text-sm">Valor:
                                            {{ session('redemption_success')['points_spent'] }} puntos</p>
                                    </div>
                                    <p class="text-stone-600 dark:text-stone-400">
                                        Nuevo saldo de puntos: <strong
                                            class="text-emerald-600 text-xl">{{ session('redemption_success')['new_balance'] }}</strong>
                                    </p>
                                </div>
                                <div class="bg-stone-50 dark:bg-stone-900 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                    <button @click="showSuccessModal = false" type="button"
                                        class="inline-flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 sm:ml-3 sm:w-auto">
                                        Aceptar y Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</x-layouts.app>