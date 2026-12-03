<?php

use Livewire\Component;
use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

new class extends Component
{
    public $dia;
    public $hora;
    public $nivel_urgencia = 1;
    public $forma = 'Ideal';
    public $color = 'Marron';
    public $descripcion;

    // Deposición que se está editando (null si se crea una nueva)
    public ?Deposicion $deposicion = null;

    // Declaramos las listas para la vista
    public array $formas = [];
    public array $colores = [];

    public function mount(?Deposicion $deposicion = null): void
    {
        $this->formas = FormaDeposicion::cases();
        $this->colores = ColorDeposicion::cases();
        $this->dia = date('Y-m-d');
        $this->hora = date('H:i');

        if ($deposicion?->exists) {
            abort_unless($deposicion->id_usuario === Auth::id(), 403);

            $this->deposicion = $deposicion;
            $this->dia = $deposicion->dia->format('Y-m-d');
            $this->hora = substr($deposicion->hora, 0, 5);
            $this->nivel_urgencia = $deposicion->nivel_urgencia;
            $this->forma = $deposicion->forma->value;
            $this->color = $deposicion->color->value;
            $this->descripcion = $deposicion->descripcion;
        }
    }

    public function guardarDeposicion()
    {
        $this->validate([
            'dia' => 'required|date',
            'hora' => 'required',
            'nivel_urgencia' => 'required|integer|min:1|max:5',
            'forma' => ['nullable', Rule::enum(FormaDeposicion::class)],
            'color' => ['nullable', Rule::enum(ColorDeposicion::class)],
            'descripcion' => 'nullable|string',
        ]);

        $datos = [
            'dia' => $this->dia,
            'hora' => $this->hora,
            'nivel_urgencia' => $this->nivel_urgencia,
            'forma' => $this->forma,
            'color' => $this->color,
            'descripcion' => $this->descripcion,
        ];

        if ($this->deposicion) {
            abort_unless($this->deposicion->id_usuario === Auth::id(), 403);

            $this->deposicion->update($datos);

            session()->flash('mensaje', 'Deposición actualizada con éxito.');
        } else {
            Deposicion::create(['id_usuario' => Auth::id(), ...$datos]);

            // Guardamos un mensaje flash para mostrar en la página de destino
            session()->flash('mensaje', 'Deposición registrada con éxito.');
        }

        // Opción 1: Redirigir por nombre de ruta (ej. 'resumen' o 'home')
        return $this->redirectRoute('verDeposiciones', navigate: true);;
    }
};
?>
<div>
    <header class="mb-8 flex flex-col items-center gap-3 text-center">
        <span class="flex size-10 lg:size-15 items-center justify-center rounded-2xl bg-lime-300 border-2 border-black text-2xl text-black shadow-[4px_4px_0_0_#000] rotate-[-6deg]">
            @if($deposicion)
                <flux:icon.pencil class="size-5 lg:size-7" />
            @else
                <flux:icon.plus class="size-5 lg:size-7" />
            @endif
        </span>
        <h1 class="text-3xl font-extrabold tracking-tight uppercase text-slate-900 sm:text-4xl">{{ $deposicion ? 'Editar' : 'Nueva' }} <span class="bg-pink-300 px-1">deposición</span></h1>
        <p class="max-w-md text-sm text-slate-500">Rellena los detalles para llevar un registro completo de tu salud intestinal.</p>
    </header>
    <div class="my-8 w-full rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-10">
    <form wire:submit.prevent="guardarDeposicion" class="flex flex-col gap-6">

        <!-- Día y hora -->
        <div class="flex flex-col gap-4 sm:flex-row">
            <label class="flex-1 text-sm font-semibold text-slate-700">
                Día
                <input type="date" wire:model="dia"
                    class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
            </label>
            <label class="flex-1 text-sm font-semibold text-slate-700">
                Hora
                <input type="time" wire:model="hora"
                    class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
            </label>
        </div>

        <!-- Color y urgencia -->
        <div class="flex flex-col gap-6 lg:flex-row">

            <!-- Color -->
            <div class="flex flex-1 flex-col items-center justify-center rounded-2xl border-2 border-black bg-violet-200 p-6 shadow-[4px_4px_0_0_#000]">
                <h3 class="mb-5 text-lg font-black text-black">Color</h3>
                <div class="flex flex-wrap justify-center gap-4">
                    <!--Marrón -->
                    <x-color color="#78350f" value="Marron" textoColor="Marrón" />
                    <!--Marrón claro-->
                    <x-color color="#b45309" value="Marron_claro" textoColor="Marrón claro"/>
                    <!--Amarilla-->
                    <x-color color="#eab308" value="Amarilla"/>
                    <!--Negra-->
                    <x-color color="#1f2937" value="Negra"/>
                    <!--Verde-->
                    <x-color color="#16a34a" value="Verde"/>
                    <!--Arcilla-->
                    <x-color color="#d6c7a1" value="Arcilla"/>
                    <!--Roja-->
                    <x-color color="#dc2626" value="Roja" />
                </div>
            </div>

            <!-- Urgencia -->
            <div class="flex flex-1 flex-col rounded-2xl border-2 border-black bg-yellow-300 p-6 lg:justify-between shadow-[4px_4px_0_0_#000]">
                <div>
                    <h3 class="mb-1 text-lg font-black text-black">Urgencia</h3>
                    <p class="mb-6 text-sm text-black/80">Indica el nivel de urgencia que sentiste.</p>
                </div>
                <div class="space-y-4">
                    <input wire:model="nivel_urgencia" class="h-2 w-full cursor-pointer accent-black" max="4" min="1" step="1" value="0" type="range" name="urgencia"/>
                    <div class="flex justify-between gap-2 text-xs font-semibold text-black">
                        <span>Sin urgencia</span>
                        <span>Leve</span>
                        <span>Moderada</span>
                        <span>Alta</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Escala de Bristol -->
        <section class="rounded-2xl border-2 border-black bg-cyan-200 p-6 shadow-[4px_4px_0_0_#000]">
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800">Textura</h3>
                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Escala de Bristol</span>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-7">
                @foreach ($formas as $opcionForma)
                    <x-forma imagen="img/forma-bristol/default/{{ $opcionForma->text_images() }}.png" tipo="Tipo {{ $loop->iteration }}" :value="$opcionForma->value" :forma="$opcionForma->label()"/>
                @endforeach
            </div>
        </section>

        <!-- Descripción -->
        <label class="text-sm font-semibold text-slate-700">
            Descripción
            <textarea wire:model="descripcion" rows="3" maxlength="255"
                class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 text-slate-800 transition focus:border-sky-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-sky-500/20"
                placeholder="Escribe una descripción...(máx. 255 caracteres)">
                
            </textarea>
        </label>

        <!-- Botón -->
        <div class="text-center">
            <button type="submit"
                class="rounded-xl bg-lime-300 px-8 py-3 font-black text-xl text-black border-2 border-black shadow-[4px_4px_0_0_#000]
                transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                {{ $deposicion ? 'GUARDAR CAMBIOS' : 'CREAR DEPOSICIÓN' }}
            </button>
            
        </div>
    </form>
    </div>
</div>