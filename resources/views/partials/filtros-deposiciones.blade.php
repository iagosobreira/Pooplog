<?php
use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
?>

<div x-data="{ abierto: false }" class="mb-8 border-2 border-black rounded-xl p-3 bg-lime-200 shadow-[4px_4px_0_0_#000]">
    <button type="button" @click="abierto = !abierto"
        class="flex w-full items-center justify-between text-sm font-semibold text-slate-700 md:hidden">
        <span class="inline-flex items-center gap-2">
            <flux:icon.funnel class="size-4" />
            Filtros
        </span>
        <flux:icon.chevron-down class="size-4 transition" ::class="abierto && 'rotate-180'" />
    </button>

    <form wire:submit.prevent="aplicarFiltros"
        :class="abierto ? 'flex mt-3 md:mt-0' : 'hidden md:flex'"
        class="flex-col md:flex-row items-center gap-2 text-sm text-black">
        <p class="font-black">Desde</p>
        <input type="date" id="filtro-fecha-inicio" wire:model="filtroFechaInicio" 
        class="p-2 w-full rounded-md border-2 border-black bg-white  focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
        <p class="font-black">Hasta</p>
        <input type="date" id="filtro-fecha-fin" wire:model="filtroFechaFin" 
        class="p-2 w-full rounded-md border-2 border-black bg-white  shadow-sm [color-scheme:light] focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
            <select wire:model="filtroColorDeposicion" 
            class="p-2 w-full rounded-md border-2 border-black bg-white shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                <option value="">Todos los colores</option>
                @foreach(ColorDeposicion::cases() as $color)
                    <option value="{{ $color->value }}">{{ $color->label() }}</option>
                @endforeach
            </select>
        <select wire:model="filtroFormaDeposicion" 
        class="p-2 w-full rounded-md border-2 border-black bg-white shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
            <option value="">Todas las formas</option>
            @foreach(FormaDeposicion::cases() as $forma)
                <option value="{{ $forma->value }}">{{ $forma->label() }}</option>
            @endforeach
        </select>
        <select wire:model="filtroUrgencia" 
        class="p-2 w-full rounded-md border-2 border-black bg-white shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
            <option value="">Todas las urgencias</option>
            <option value="1">Sin urgencia</option>
            <option value="2">Leve</option>
            <option value="3">Moderada</option>
            <option value="4">Alta</option>
        </select>
        
        <button type="submit"
            class=" w-full items-center justify-center gap-2 rounded-xl p-2 border-2 border-black bg-violet-300  text-sm font-black text-black
            shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
            Filtrar
        </button>
        <button type="button"
            wire:click="borrarFiltros"
            class=" w-full items-center justify-center gap-2 rounded-xl p-2 border-2 border-black bg-white text-sm font-black text-black shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
            Borrar filtros
        </button>
        
    </form>
</div>