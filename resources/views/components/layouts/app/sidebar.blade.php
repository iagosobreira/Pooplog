@php
    $navigationLinks = [
        ['route' => 'resumen', 'icon' => 'home', 'label' => 'Resumen'],
        ['route' => 'crearDeposicion', 'icon' => 'plus', 'label' => 'Crear Deposición'],
        ['route' => 'verDeposiciones', 'icon' => 'eye', 'label' => 'Ver Deposiciones'],
        ['route' => 'calendario', 'icon' => 'calendar-days', 'label' => 'Calendario'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-linear-to-br from-slate-50 via-white to-sky-50/50 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen">
            <!-- Mobile Overlay -->
            <div
                x-show="sidebarOpen"
                x-on:click="sidebarOpen = false"
                x-transition.opacity
                class="fixed inset-0 z-20 bg-black/40 lg:hidden"
                style="display: none;"
            ></div>

            <!-- Sidebar -->
            <aside
                class="fixed inset-y-0 left-0 z-30 flex w-64 -translate-x-full flex-col gap-4 border-r-2 border-black bg-yellow-300 p-4 transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
                x-bind:class="{ '-translate-x-full': ! sidebarOpen, 'translate-x-0': sidebarOpen }"
            >
                <button type="button" x-on:click="sidebarOpen = false" class="self-end rounded-lg p-1 text-slate-500 hover:bg-slate-100 lg:hidden">
                    <flux:icon.x-mark class="size-5" />
                </button>

                <a href="{{ route('resumen') }}" class="flex items-center gap-3 rounded-2xl px-2 py-2 transition hover:bg-lime-300" wire:navigate>
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-pink-300 text-xl shadow-[4px_4px_0_0_#000] rotate-[-6deg]">💩</span>
                    <span class="grid leading-tight">
                        <span class="text-sm font-bold text-slate-900">Registro</span>
                        <span class="text-xs font-medium text-slate-500">Deposiciones</span>
                    </span>
                </a>

                <nav class="grid gap-1">
                    <span class="px-3 text-xs font-medium text-slate-500">Platform</span>

                    @foreach ($navigationLinks as $navigationLink)
                        @php($isCurrent = request()->routeIs($navigationLink['route']))

                        <a
                            href="{{ route($navigationLink['route']) }}"
                            wire:navigate
                            @class([
                                'flex items-center gap-3 rounded-xl border-2 px-3 py-2.5 font-bold text-black transition',
                                'border-black bg-lime-300 shadow-[3px_3px_0_0_#000]' => $isCurrent,
                                'border-transparent hover:border-black hover:bg-white' => ! $isCurrent,
                            ])
                        >
                            <x-dynamic-component :component="'flux::icon.'.$navigationLink['icon']" class="size-5" />
                            {{ $navigationLink['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex-1"></div>

                <!-- Desktop User Menu -->
                <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                    <button
                        type="button"
                        x-on:click="open = ! open"
                        class="flex w-full items-center gap-2 rounded-2xl border-2 border-black bg-white p-2 text-slate-800 shadow-[4px_4px_0_0_#000] transition hover:bg-lime-200"
                    >
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-violet-300 text-sm font-black text-black">
                            {{ auth()->user()->initials() }}
                        </span>
                        <span class="flex-1 truncate text-left text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                        <flux:icon.chevrons-up-down class="size-4 text-slate-400" />
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        class="absolute bottom-full left-0 mb-2 w-[240px] rounded-2xl border-2 border-black bg-white p-1.5 shadow-[4px_4px_0_0_#000]"
                        style="display: none;"
                    >
                        <div class="flex items-center gap-3 px-2 py-2 text-left text-sm">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-violet-300 font-black text-black shadow-sm">
                                {{ auth()->user()->initials() }}
                            </span>
                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</span>
                            </div>
                        </div>

                        <hr class="my-1 border-slate-100" />

                        <a href="/settings/profile" wire:navigate class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-slate-700 hover:bg-cyan-200 hover:text-black">
                            <flux:icon.cog class="size-5 text-slate-400" />
                            Settings
                        </a>

                        <hr class="my-1 border-slate-100" />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-slate-700 hover:bg-red-300 hover:text-black">
                                <flux:icon.arrow-right-start-on-rectangle class="size-5 text-slate-400" />
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <!-- Mobile Header -->
                <header class="sticky top-0 z-10 flex items-center gap-2 border-b-2 border-black bg-yellow-300 px-4 py-2 lg:hidden">
                    <button type="button" x-on:click="sidebarOpen = true" class="rounded-lg p-1 text-black hover:bg-yellow-200">
                        <flux:icon.bars-2 class="size-6" />
                    </button>

                    <a href="{{ route('resumen') }}" class="ml-2 flex items-center gap-2" wire:navigate>
                        <span class="flex size-8 items-center justify-center rounded-lg border-2 border-black bg-pink-300 text-base">💩</span>
                        <span class="text-sm font-black uppercase text-black">Deposiciones</span>
                    </a>

                    <div class="flex-1"></div>

                    <!-- Mobile User Menu -->
                    <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                        <button type="button" x-on:click="open = ! open" class="flex items-center gap-1 rounded-xl p-1 text-black hover:bg-yellow-200">
                            <span class="flex size-8 items-center justify-center rounded-lg bg-violet-300 text-sm font-black text-black">
                                {{ auth()->user()->initials() }}
                            </span>
                            <flux:icon.chevron-down class="size-4 text-slate-400" />
                        </button>

                        <div
                            x-show="open"
                            x-transition
                            class="absolute right-0 top-full mt-2 w-[240px] rounded-2xl border-2 border-black bg-white p-1.5 shadow-[4px_4px_0_0_#000]"
                            style="display: none;"
                        >
                            <div class="flex items-center gap-3 px-2 py-2 text-left text-sm">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border-2 border-black bg-violet-300 font-black text-black">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</span>
                                </div>
                            </div>

                            <hr class="my-1 border-slate-100" />

                            <a href="/settings/profile" wire:navigate class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-slate-700 hover:bg-cyan-200 hover:text-black">
                                <flux:icon.cog class="size-5 text-slate-400" />
                                Settings
                            </a>

                            <hr class="my-1 border-slate-100" />

                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-slate-700 hover:bg-red-300 hover:text-black">
                                    <flux:icon.arrow-right-start-on-rectangle class="size-5 text-slate-400" />
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                {{ $slot }}
            </div>
        </div>

        @fluxScripts
    </body>
</html>
