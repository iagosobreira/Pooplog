<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Deposicion;
use App\Enums\FormaDeposicion;
use App\Enums\ColorDeposicion;

new class extends Component
{

    public Carbon $mesSeleccionado;
    public int $anioSeleccionado;

    public function mount(): void
    {
        $this->mesSeleccionado = Carbon::today()->startOfMonth();
        $this->anioSeleccionado = Carbon::today()->year;
    }

    public function reducirMes(): void
    {
        $this->mesSeleccionado = $this->mesSeleccionado->subMonth();
    }

    public function aumentarMes(): void
    {
        if ($this->esMesActual) {
            return;
        }

        $this->mesSeleccionado = $this->mesSeleccionado->addMonth();

        unset($this->esMesActual);
    }

    public function reducirAnnio(): void
    {
        $this->anioSeleccionado--;
    }

    public function aumentarAnnio(): void
    {
        if ($this->esAnnioActual) {
            return;
        }

        $this->anioSeleccionado++;

        unset($this->esAnnioActual);
    }


    #[Computed]
    public function esMesActual(): bool
    {
        return $this->mesSeleccionado->gte(Carbon::today()->startOfMonth());
    }

    #[Computed]
    public function esAnnioActual(): bool
    {
        return $this->anioSeleccionado >= Carbon::today()->year;
    }
    
    #[Computed]
    public function nombreMes(): string
    {
        return $this->mesSeleccionado->copy()->locale('es')->translatedFormat('F Y');
    }

    #[Computed]
    public function nombreAno(): string
    {
        return Carbon::today()->locale('es')->year;
    }

    #[Computed]
    public function deposiciones()
    {
        return Deposicion::where('id_usuario', auth()->id())->get();
    }

    #[Computed]
    public function obtenerGraficaMensual(): array
    {

        $dias = collect(CarbonPeriod::create(
            $this->mesSeleccionado->copy(),
            $this->mesSeleccionado->copy()->endOfMonth(),
        ));

        $conteoPorDia = $this->deposiciones
            ->groupBy(fn (Deposicion $deposicion) => $deposicion->dia->toDateString())
            ->map->count();
        
        return [
            'etiquetas' => $dias->map(fn (Carbon $dia) => $dia->translatedFormat('D d'))->all(),
            'valores' => $dias->map(fn (Carbon $dia) => $conteoPorDia->get($dia->toDateString(), 0))->all(),
        ];
    }

    #[Computed]
    public function obtenerGraficaColores(): array
    {
        $conteoPorColor=$this->deposiciones
        ->groupBy(fn (Deposicion $deposicion) => $deposicion->color?->value)
        ->map->count();

        $colores = collect(ColorDeposicion::cases());

        return[
            'etiquetas' => $colores->map(fn (ColorDeposicion $color) => $color->label())->all(),
            'valores' => $colores->map(fn (ColorDeposicion $color) => $conteoPorColor->get($color->value, 0))->all(),
            'colores' => $colores->map(fn (ColorDeposicion $color) => $color->hex())->all(),
        ];
    }

    #[Computed]
    public function obtenerGraficaAnual(): array
    {
        $inicioAnnio = Carbon::create($this->anioSeleccionado)->startOfYear();

        $meses = collect(CarbonPeriod::create(
            $inicioAnnio,
            '1 month',
            $inicioAnnio->copy()->endOfYear(),
        ));

        $conteoPorMes = $this->deposiciones
            ->groupBy(fn (Deposicion $deposicion) => $deposicion->dia->format('Y-m'))
            ->map->count();
        
        return [
            'etiquetas' => $meses->map(fn (Carbon $mes) => Str::ucfirst($mes->translatedFormat('F Y')))->all(),
            'valores' => $meses->map(fn (Carbon $mes) => $conteoPorMes->get($mes->format('Y-m'), 0))->all(),
        ];
    }

    #[Computed]
    public function obtenerDeposicionHabitual(): ?FormaDeposicion
    {
        $formaMasFrecuente=$this->deposiciones
        ->groupBy(fn (Deposicion $deposicion) => $deposicion->forma?->value)
        ->map->count()
        ->sortDesc()
        ->keys()
        ->first();
        
        return $formaMasFrecuente ? FormaDeposicion::from($formaMasFrecuente) : null;
    }
    
};
?>

<div>
    <h1 class="text-2xl font-black tracking-tight">RESUMEN DE <span class="bg-yellow-300">DEPOSICIÓN</span></h1>
    <section class="grid grid-cols-1 lg:grid-cols-3 lg:auto-rows-fr gap-4">
        <!--Contenedor de la gráfica de colores y deposición habitual-->
        <div class="min-w-0 flex flex-col gap-4 border-2 border-black p-4 rounded-lg bg-pink-200 items-center shadow-[4px_4px_0px_black]">
            <!-- Gráfica de colores de las deposiciones -->
            <x-grafica tipo="pie" :datos="$this->obtenerGraficaColores" titulo="Colores de las deposiciones" leyenda 
                class="w-full border-2 bg-white border-black rounded-lg p-2" />

            <!-- Deposición Habitual -->
            <div class="flex flex-col border-2 border-black p-4 rounded-lg bg-yellow-300 w-full items-center">
                <p class="text-md text-gray-800 font-semibold">DEPOSICIÓN HABITUAL</p>
                @if ($this->obtenerDeposicionHabitual)
                    <img src="{{ asset('img/forma-bristol/default/' . $this->obtenerDeposicionHabitual->text_images() . '.png') }}"
                        class="w-35 h-35">
                    <p class="border-2 border-black bg-white p-2 rounded-2xl">{{ $this->obtenerDeposicionHabitual->label() }}</p>
                @else
                    <p>Sin datos</p>
                @endif
            </div>
        </div>

        <!--Gráfica Mensual-->
        <div class="lg:col-span-2 min-w-0 flex flex-col border-2 border-black p-4 rounded-lg bg-white w-full shadow-[4px_4px_0px_black]">
            <div class="flex items-center justify-between mb-2">
                <button type="button" wire:click="reducirMes" aria-label="Mes anterior"
                class="border-2 border-black rounded-lg px-3 py-1 bg-yellow-300 font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">◀</button>
                <span class="font-black">{{ $this->nombreMes }}</span>
                <button type="button" wire:click="aumentarMes" aria-label="Mes siguiente" @disabled($this->esMesActual)
                class="border-2 border-black rounded-lg px-3 py-1 bg-yellow-300 font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none disabled:opacity-40 disabled:pointer-events-none">▶</button>
            </div>


            <x-grafica wire:key="grafica-mensual-{{ $mesSeleccionado->format('Y-m') }}" :datos="$this->obtenerGraficaMensual" :color="'#22d3ee'" class="h-80 lg:h-full" :titulo="'Deposiciones ' . $this->nombreMes" />
        </div>

        <!--Gráfica Anual-->
        <div class="flex flex-col border-2 border-black p-4 rounded-lg bg-white w-full lg:col-span-3 min-w-0 shadow-[4px_4px_0px_black]">
            <div class="flex items-center justify-between mb-2">

                <button type="button" wire:click="reducirAnnio" aria-label="Mes anterior"

                class="border-2 border-black rounded-lg px-3 py-1 bg-yellow-300 font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">◀</button>

                <span class="font-black">{{ $anioSeleccionado }}</span>
                
                <button type="button" wire:click="aumentarAnnio" aria-label="Mes siguiente" @disabled($this->esAnnioActual)
                class="border-2 border-black rounded-lg px-3 py-1 bg-yellow-300 font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none disabled:opacity-40 disabled:pointer-events-none">▶</button>

            </div>
            <x-grafica wire:key="grafica-anual-{{$anioSeleccionado}}" :datos="$this->obtenerGraficaAnual" :color="'#a78bfa'" class="h-80 lg:h-full " titulo="Deposiciones {{$this->nombreAno}}" />
        </div>
    </section>

    


</div>