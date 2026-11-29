@php
    $secciones = [
        ['route' => 'settings.profile', 'label' => 'Perfil', 'icon' => 'user'],
        ['route' => 'settings.password', 'label' => 'Contraseña', 'icon' => 'key'],
        ['route' => 'settings.appearance', 'label' => 'Apariencia', 'icon' => 'swatch'],
    ];
@endphp

<div class="flex w-full flex-col gap-6 md:flex-row md:items-start">
    <!-- Menú de secciones: en móvil tres pestañas en fila, en escritorio una columna -->
    <nav class="grid grid-cols-3 gap-2 md:flex md:w-52 md:flex-col">
        @foreach ($secciones as $seccion)
            @php
                $activa = request()->routeIs($seccion['route']);
            @endphp
            <a href="{{ route($seccion['route']) }}" wire:navigate
                class="flex min-w-0 items-center justify-center gap-2 rounded-xl border-2 border-black px-2 py-2 text-sm font-black text-black transition md:justify-start md:px-4 md:text-base
                {{ $activa ? 'bg-lime-300 shadow-[4px_4px_0_0_#000]' : 'bg-white hover:-translate-y-0.5 hover:shadow-[4px_4px_0_0_#000]' }}">
                <flux:icon :name="$seccion['icon']" class="hidden size-5 shrink-0 sm:block" />
                {{ $seccion['label'] }}
            </a>
        @endforeach
    </nav>

    <!-- Contenido de la sección -->
    <div class="flex-1 rounded-2xl border-2 border-black bg-white p-6 shadow-[4px_4px_0_0_#000] sm:p-8">
        <h2 class="text-xl font-black text-black">{{ $heading ?? '' }}</h2>
        <p class="mt-1 text-sm text-slate-500">{{ $subheading ?? '' }}</p>

        <div class="mt-6 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
