<?php

use App\Models\Deposicion;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    //Primer día del mes que se está viendo
    public Carbon $mesSeleccionado;

    //Día pulsado en el calendario en formato 'Y-m-d' (null si no hay ninguno)
    public ?string $diaSeleccionado = null;

    public function mount(): void
    {
        $this->mesSeleccionado = Carbon::today()->startOfMonth();
    }

    public function reducirMes(): void
    {
        $this->mesSeleccionado = $this->mesSeleccionado->copy()->subMonth();
        $this->diaSeleccionado = null;
    }

    public function aumentarMes(): void
    {
        //No se puede avanzar más allá del mes actual
        if ($this->esMesActual()) {
            return;
        }

        $this->mesSeleccionado = $this->mesSeleccionado->copy()->addMonth();
        $this->diaSeleccionado = null;
    }

    public function seleccionarDia(string $fecha): void
    {
        //Si se pulsa el día que ya estaba seleccionado, se cierra el detalle
        if ($this->diaSeleccionado === $fecha) {
            $this->diaSeleccionado = null;

            return;
        }

        //Solo se pueden elegir días del mes que se está viendo y que no sean futuros
        $dia = Carbon::parse($fecha);

        if ($dia->isSameMonth($this->mesSeleccionado) && ! $dia->isFuture()) {
            $this->diaSeleccionado = $dia->toDateString();
        }
    }

    public function cerrarDetalle(): void
    {
        $this->diaSeleccionado = null;
    }

    #[Computed]
    public function esMesActual(): bool
    {
        return $this->mesSeleccionado->isSameMonth(Carbon::today());
    }

    #[Computed]
    public function nombreMes(): string
    {
        return Str::ucfirst($this->mesSeleccionado->copy()->locale('es')->translatedFormat('F Y'));
    }

    //Deposiciones del usuario en el mes seleccionado, agrupadas por día: ['2026-10-05' => [...], ...]
    #[Computed]
    public function deposicionesPorDia(): Collection
    {
        return Deposicion::where('id_usuario', auth()->id())
            //whereDate compara solo la fecha: 'dia' se guarda con hora ('2026-09-30 00:00:00')
            //y con un whereBetween de fechas se perdería el último día del mes
            ->whereDate('dia', '>=', $this->mesSeleccionado->copy()->startOfMonth()->toDateString())
            ->whereDate('dia', '<=', $this->mesSeleccionado->copy()->endOfMonth()->toDateString())
            ->orderBy('hora')
            ->get()
            ->groupBy(fn (Deposicion $deposicion) => $deposicion->dia->toDateString());
    }

    //Días que se pintan en el calendario. Empieza en lunes y acaba en domingo,
    //así que incluye algunos días del mes anterior y del siguiente para completar las semanas
    #[Computed]
    public function dias(): array
    {
        $inicio = $this->mesSeleccionado->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $fin = $this->mesSeleccionado->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $dias = [];

        foreach (CarbonPeriod::create($inicio, $fin) as $dia) {
            $fecha = $dia->toDateString();
            $delMes = $dia->isSameMonth($this->mesSeleccionado);

            $dias[] = [
                'fecha' => $fecha,
                'numero' => $dia->day,
                'esHoy' => $dia->isToday(),
                'delMes' => $delMes,
                'sePuedePulsar' => $delMes && ! $dia->isFuture(),
                'deposiciones' => $this->deposicionesPorDia->get($fecha, collect()),
            ];
        }

        return $dias;
    }

    #[Computed]
    public function totalMes(): int
    {
        return $this->deposicionesPorDia->sum(fn (Collection $deposiciones) => $deposiciones->count());
    }

    #[Computed]
    public function deposicionesDia(): Collection
    {
        if (! $this->diaSeleccionado) {
            return collect();
        }

        return $this->deposicionesPorDia->get($this->diaSeleccionado, collect());
    }

    //Ejemplo: "Lunes 05 de octubre"
    #[Computed]
    public function tituloDia(): string
    {
        return Str::ucfirst(Carbon::parse($this->diaSeleccionado)->locale('es')->translatedFormat('l d \d\e F'));
    }
};
?>

<!-- Ocupa todo el alto de la pantalla: se resta el relleno del layout (3rem) y la cabecera móvil (58px).
     En móvil la altura es fija para que no haya scroll; desde tablet es mínima y puede crecer.
     En escritorio no hay cabecera y el relleno es de 4rem. -->
<div class="flex h-[calc(100dvh-3rem-58px)] w-full flex-col sm:h-auto sm:min-h-[calc(100dvh-3rem-58px)] lg:min-h-[calc(100dvh-4rem)]">
    <h1 class="mb-4 text-2xl font-black tracking-tight">CALENDARIO <span class="bg-lime-300">DEPOSICIONES</span></h1>

    <section class="flex min-h-0 flex-1 flex-col gap-4">
        <!-- Calendario -->
        <div class="flex min-h-0 min-w-0 flex-1 flex-col rounded-lg border-2 border-black bg-white p-4 shadow-[4px_4px_0px_black]">
            <!-- Navegación de mes -->
            <div class="mb-4 flex items-center justify-between">
                <button type="button" wire:click="reducirMes" aria-label="Mes anterior"
                    class="border-2 border-black rounded-lg px-3 py-1 bg-yellow-300 font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">◀</button>
                <div class="text-center">
                    <p class="font-black">{{ $this->nombreMes }}</p>
                    <p class="text-xs text-slate-600">{{ $this->totalMes }} {{ $this->totalMes === 1 ? 'deposición' : 'deposiciones' }}</p>
                </div>
                <button type="button" wire:click="aumentarMes" aria-label="Mes siguiente" @disabled($this->esMesActual)
                    class="border-2 border-black rounded-lg px-3 py-1 bg-yellow-300 font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none disabled:opacity-40 disabled:pointer-events-none">▶</button>
            </div>

            <!-- Rejilla: 7 columnas, la primera fila son los nombres de los días.
                 Las semanas se reparten el alto que queda. En móvil se encogen lo necesario para caber;
                 desde tablet miden como mínimo 6rem -->
            <div class="grid min-h-0 flex-1 grid-cols-7 gap-1 sm:gap-2 grid-rows-[auto_repeat(var(--semanas),minmax(0,1fr))] sm:grid-rows-[auto_repeat(var(--semanas),minmax(6rem,1fr))]"
                style="--semanas: {{ count($this->dias) / 7 }}">
                @foreach (['L', 'M', 'X', 'J', 'V', 'S', 'D'] as $diaSemana)
                    <div class="rounded-lg border-2 border-black bg-cyan-200 py-1 text-center text-sm font-black sm:text-base">{{ $diaSemana }}</div>
                @endforeach

                @foreach ($this->dias as $dia)
                    @php
                        $total = $dia['deposiciones']->count();
                        $seleccionado = $diaSeleccionado === $dia['fecha'];
                        //En la celda caben 3 líneas: si hay más de 3 deposiciones se muestran 2 y la línea "+N más"
                        $visibles = $total > 3 ? 2 : 3;

                        //Fondo de la celda: seleccionado, con registros o vacío
                        if ($seleccionado) {
                            $fondo = 'bg-lime-300 shadow-[3px_3px_0_0_#000]';
                        } elseif ($total > 0) {
                            $fondo = 'bg-pink-200';
                        } else {
                            $fondo = 'bg-white';
                        }

                        //Los días que no se pueden pulsar salen atenuados y sin efecto al pasar el ratón
                        $estado = $dia['sePuedePulsar']
                            ? 'hover:-translate-y-0.5 hover:shadow-[3px_3px_0_0_#000]'
                            : 'opacity-40';
                    @endphp

                    <button type="button"
                        wire:key="dia-{{ $dia['fecha'] }}"
                        wire:click="seleccionarDia('{{ $dia['fecha'] }}')"
                        @disabled(! $dia['sePuedePulsar'])
                        class="flex h-full min-h-0 min-w-0 flex-col items-center overflow-hidden rounded-lg border-2 border-black p-1 transition sm:p-2 {{ $fondo }} {{ $estado }}">
                        <!-- Número del día y total de deposiciones -->
                        <div class="flex w-full items-start justify-between">
                            <span class="text-sm font-black sm:text-base {{ $dia['esHoy'] ? 'rounded-md border-2 border-black bg-yellow-300 px-1' : '' }}">{{ $dia['numero'] }}</span>

                            @if ($total > 0)
                                <span class="rounded-full border border-black bg-white px-1 text-[10px] font-black leading-3 sm:border-2 sm:px-1.5 sm:text-xs sm:leading-4">{{ $total }}</span>
                            @endif
                        </div>

                        <!-- Lista de deposiciones: punto de color + forma (máximo 3 líneas) -->
                        @if ($total > 0)
                            <ul class="mt-1 flex w-full min-w-0 flex-wrap justify-center gap-1 sm:flex-col sm:flex-nowrap sm:gap-0.5">
                                @foreach ($dia['deposiciones']->take($visibles) as $deposicion)
                                    <li class="flex min-w-0 items-center gap-1"
                                        title="{{ Str::substr($deposicion->hora, 0, 5) }} · {{ $deposicion->color?->label() ?? 'Sin color' }} · {{ $deposicion->forma?->label() ?? 'Sin forma' }}">
                                        <span class="size-3 shrink-0 rounded-full border border-black"
                                            style="background-color: {{ $deposicion->color?->hex() ?? '#ffffff' }}"></span>
                                        <span class="hidden truncate text-xs font-semibold leading-tight text-slate-700 sm:block sm:text-sm">{{ $deposicion->forma?->label() ?? 'Sin forma' }}</span>
                                    </li>
                                @endforeach

                                @if ($total > $visibles)
                                    <li class="whitespace-nowrap text-[10px] font-semibold leading-tight text-slate-500 sm:text-xs">
                                        +{{ $total - $visibles }}<span class="hidden sm:inline"> más</span>
                                    </li>
                                @endif
                            </ul>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Popup con el detalle del día seleccionado -->
    @if ($diaSeleccionado)
        <!-- Fondo oscuro: al pulsar fuera del popup o con Escape se cierra -->
        <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4"
            wire:click.self="cerrarDetalle"
            x-on:keydown.escape.window="$wire.cerrarDetalle()">
            <div role="dialog" aria-modal="true" aria-labelledby="titulo-detalle"
                class="flex max-h-[85vh] w-full flex-col gap-4 rounded-lg sm:w-auto border-2 border-black bg-pink-200 p-4 shadow-[6px_6px_0_0_#000]">
                <div class="flex items-center justify-between">
                    <h2 id="titulo-detalle" class="text-lg font-black">{{ $this->tituloDia }}</h2>
                    <button type="button" wire:click="cerrarDetalle" aria-label="Cerrar detalle"
                        class="flex size-8 items-center justify-center rounded-lg border-2 border-black bg-white font-black shadow-[2px_2px_0px_black] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">✕</button>
                </div>

                <!-- Si hay muchas deposiciones, se hace scroll dentro del popup -->
                <div class="overflow-y-auto p-1 pb-2 pr-2">
                    @if ($this->deposicionesDia->isEmpty())
                        <div class="flex flex-col items-center gap-3 rounded-2xl border-2 border-black bg-white p-4 text-center sm:w-72 lg:w-80">
                            <p class="text-sm text-slate-600">No hay deposiciones este día.</p>
                            <a href="{{ route('crearDeposicion') }}" wire:navigate
                                class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-black bg-lime-300 px-4 py-2 font-black text-black shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                                <flux:icon.plus class="size-4" />
                                Nueva deposición
                            </a>
                        </div>
                    @else
                        <!-- Tarjetas de ancho fijo: 1 columna si solo hay una deposición, 2 si hay más -->
                        <div class="grid grid-cols-1 gap-4 {{ $this->deposicionesDia->count() > 1 ? 'sm:grid-cols-2' : '' }}">
                            @foreach ($this->deposicionesDia as $deposicion)
                                <div wire:key="detalle-{{ $deposicion->id }}" class="flex items-center gap-3 rounded-2xl border-2 border-black bg-white p-3 shadow-[3px_3px_0_0_#000] sm:w-72 lg:w-80 lg:gap-4 lg:p-4">
                                    <img src="{{ asset('img/forma-bristol/' . ($deposicion->color?->value ?? 'default') . '/' . $deposicion->forma?->text_images() . '.png') }}"
                                        alt="Imagen de la deposición"
                                        class="size-14 shrink-0 rounded-lg border-2 border-black bg-pink-100 object-contain p-1 lg:size-20">

                                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-black lg:text-lg">{{ Str::substr($deposicion->hora, 0, 5) }}</span>
                                            <a href="{{ route('editarDeposicion', $deposicion) }}" wire:navigate title="Editar deposición"
                                                class="flex size-8 items-center justify-center rounded-full bg-white/90 text-slate-400 shadow-sm ring-1 ring-slate-200 transition hover:bg-amber-400 hover:text-white hover:ring-amber-400">
                                                <flux:icon.pencil class="size-4" />
                                            </a>
                                        </div>
                                        <p class="truncate text-sm font-semibold lg:text-base">{{ $deposicion->forma?->label() ?? 'Sin forma' }}</p>
                                        <div class="flex items-center justify-between text-xs text-slate-600 lg:text-sm">
                                            <span>{{ $deposicion->color?->label() ?? 'Sin color' }}</span>
                                            <!-- Urgencia: 4 puntos, rellenos hasta el nivel -->
                                            <div class="flex gap-1" title="Urgencia {{ $deposicion->nivel_urgencia }}">
                                                @for ($nivel = 1; $nivel <= 4; $nivel++)
                                                    <span class="size-2 rounded-full {{ $nivel <= $deposicion->nivel_urgencia ? 'bg-black' : 'bg-white border-black border' }}"></span>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
