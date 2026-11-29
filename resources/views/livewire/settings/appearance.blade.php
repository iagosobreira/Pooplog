<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Apariencia" subheading="Elige el tema de la aplicación">
        <div x-data class="flex flex-wrap gap-3">
            <button type="button" x-on:click="$flux.appearance = 'light'"
                class="flex items-center gap-2 rounded-xl border-2 border-black px-4 py-2 font-black text-black transition hover:-translate-y-0.5"
                x-bind:class="$flux.appearance === 'light' ? 'bg-lime-300 shadow-[4px_4px_0_0_#000]' : 'bg-white'">
                <flux:icon.sun class="size-5" />
                Claro
            </button>
            <button type="button" x-on:click="$flux.appearance = 'dark'"
                class="flex items-center gap-2 rounded-xl border-2 border-black px-4 py-2 font-black text-black transition hover:-translate-y-0.5"
                x-bind:class="$flux.appearance === 'dark' ? 'bg-lime-300 shadow-[4px_4px_0_0_#000]' : 'bg-white'">
                <flux:icon.moon class="size-5" />
                Oscuro
            </button>
            <button type="button" x-on:click="$flux.appearance = 'system'"
                class="flex items-center gap-2 rounded-xl border-2 border-black px-4 py-2 font-black text-black transition hover:-translate-y-0.5"
                x-bind:class="$flux.appearance === 'system' ? 'bg-lime-300 shadow-[4px_4px_0_0_#000]' : 'bg-white'">
                <flux:icon.computer-desktop class="size-5" />
                Sistema
            </button>
        </div>
    </x-settings.layout>
</section>
