<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-stone-50 dark:bg-stone-900 font-sans text-stone-800 dark:text-stone-200">
    <flux:sidebar sticky stashable
        class="border-e border-emerald-900 bg-emerald-950 text-emerald-100 flex flex-col h-full font-sans">
        <flux:sidebar.toggle class="lg:hidden text-emerald-100" icon="x-mark" />

        <div class="flex items-center gap-3 px-2 py-4 mb-6">
            <div class="p-2.5 bg-emerald-800 rounded-xl shadow-lg border border-emerald-700/50">
                <!-- Gift Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                    class="size-6 text-amber-300">
                    <path
                        d="M11.645 2.015q.092-.09.2-.179a9 9 0 0 1 .716-.532l.063-.043a.25.25 0 0 1 .374.225q0 .126-.053.251l-.093.203a9 9 0 0 0-.528 1.486l-.026.1a.25.25 0 0 1-.416.082l-.048-.046a9 9 0 0 1-.395-.42q-.116-.134-.239-.28l-.042-.055a.25.25 0 0 1 .231-.415q.114.004.25.043.14.038.291.096l.01.004ZM7.5 13.5v5.25a3 3 0 0 0 3 3h3a3 3 0 0 0 3-3V13.5h-9ZM10.5 4.5a3 3 0 0 0-3 3v.75h9V7.5a3 3 0 0 0-3-3h-3ZM7.5 9.75v1.5h9v-1.5h-9ZM9.75 3a4.5 4.5 0 0 0-4.5 4.5v12.75A4.5 4.5 0 0 0 9.75 24.75h4.5A4.5 4.5 0 0 0 18.75 20.25V7.5A4.5 4.5 0 0 0 14.25 3h-4.5Z" />
                </svg>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-lg leading-tight tracking-wide text-white">Sistema de</span>
                <span class="font-bold text-lg leading-tight tracking-wide text-emerald-400">Puntos</span>
            </div>
        </div>

        <flux:navlist variant="outline" class="space-y-3 flex-1">
            <flux:navlist.group :heading="__('GENERAL')"
                class="grid gap-2 text-xs font-bold text-emerald-400/80 tracking-wider">
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                    wire:navigate
                    class="hover:bg-emerald-800/50 hover:text-white data-[current]:bg-emerald-800 data-[current]:text-white transition-all duration-200 rounded-lg py-2.5 font-medium text-emerald-100">
                    {{ __('Dashboard') }}
                </flux:navlist.item>
            </flux:navlist.group>

            <flux:navlist.group :heading="__('GESTIÓN')"
                class="grid gap-2 text-xs font-bold text-emerald-400/80 tracking-wider mt-4">
                <flux:navlist.item icon="users" :href="route('customers.index')"
                    :current="request()->routeIs('customers.*')" wire:navigate
                    class="hover:bg-emerald-800/50 hover:text-white data-[current]:bg-emerald-800 data-[current]:text-white transition-all duration-200 rounded-lg py-2.5 font-medium text-emerald-100">
                    {{ __('Clientes') }}
                </flux:navlist.item>
                <flux:navlist.item icon="shopping-bag" :href="route('products.index')"
                    :current="request()->routeIs('products.*')" wire:navigate
                    class="hover:bg-emerald-800/50 hover:text-white data-[current]:bg-emerald-800 data-[current]:text-white transition-all duration-200 rounded-lg py-2.5 font-medium text-emerald-100">
                    {{ __('Productos') }}
                </flux:navlist.item>
                <flux:navlist.item icon="currency-dollar" :href="route('transactions.index')"
                    :current="request()->routeIs('transactions.*')" wire:navigate
                    class="hover:bg-emerald-800/50 hover:text-white data-[current]:bg-emerald-800 data-[current]:text-white transition-all duration-200 rounded-lg py-2.5 font-medium text-emerald-100">
                    {{ __('Registrar Compra') }}
                </flux:navlist.item>
            </flux:navlist.group>
        </flux:navlist>

        <flux:spacer />

        <div class="mt-auto pt-6 border-t border-emerald-900/50">
            <div class="text-xs text-emerald-400/60 text-center">v1.0.0</div>
        </div>

    </flux:sidebar>

    <flux:header class="lg:hidden bg-emerald-950 text-white border-b border-emerald-900">
        <flux:sidebar.toggle class="lg:hidden text-emerald-100" icon="bars-2" inset="left" />
        <flux:spacer />
        <span class="font-bold text-white tracking-wide">Sistema de Puntos</span>
    </flux:header>

    <flux:main class="p-0 sm:p-6 lg:p-8">
        {{ $slot }}
    </flux:main>

    @fluxScripts
</body>

</html>