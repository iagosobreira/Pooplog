<?php

use Livewire\Component;
use App\Models\Deposicion;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Enums\FormaDeposicion;
use App\Enums\ColorDeposicion;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

new class extends Component
{
    use WithPagination;

    //Variable para almacenar la deposición cuya descripción está visible
    public $descripcionVisible = null;

    //Variables para los filtros
    public $filtroFechaInicio = null;
    public $filtroFechaFin = null;
    public $filtroColorDeposicion = null;
    public $filtroFormaDeposicion = null;
    public $filtroUrgencia = null;

    //Array para almacenar los filtros aplicados
    public array $filtrosAplicados = [];


    //Ver la descripción de una deposición si la tiene
    public function verDescripcion($id)
    {
        if($id === $this->descripcionVisible) {
            $this->descripcionVisible = null;
        } else {
            $this->descripcionVisible = $id;
        }
    }
    //Formatear la fecha para mostrar el día de la semana
    public function formatDate($date)
    {
        return ucfirst(Carbon::parse($date)->locale('es')->dayName);
    }

    //Borrar Card Deposicion
    public function borrarDeposicion(int $id): void
    {
        Deposicion::where('id', $id)->where('id_usuario', Auth::id())->delete();

        if ($this->deposiciones->isEmpty() && $this->getPage() > 1) {
            $this->previousPage();
        }

        unset($this->deposiciones);
    }

    //Lista paginada de deposiciones con los filtros aplicados
    #[Computed]
    public function deposiciones()
    {
        return $this->consultaFiltrada()->paginate(6);
    }

    //Consulta de las deposiciones del usuario con los filtros aplicados
    public function consultaFiltrada(): Builder
    {
        $filtros = $this->filtrosAplicados;
        $query = Deposicion::where('id_usuario', Auth::id());

        //whereDate compara solo la fecha: 'dia' se guarda con hora ('2026-10-31 00:00:00')
        //y con un where normal el filtro 'Hasta' dejaría fuera el último día
        if (! empty($filtros['fechaInicio'])) {
            $query->whereDate('dia', '>=', $filtros['fechaInicio']);
        }
        if (! empty($filtros['fechaFin'])) {
            $query->whereDate('dia', '<=', $filtros['fechaFin']);
        }
        if (! empty($filtros['color'])) {
            $query->where('color', $filtros['color']);
        }
        if (! empty($filtros['forma'])) {
            $query->where('forma', $filtros['forma']);
        }
        if (! empty($filtros['urgencia'])) {
            $query->where('nivel_urgencia', $filtros['urgencia']);
        }

        return $query->orderByDesc('dia')->orderByDesc('hora');
    }

    //Aplicar los filtros seleccionados
    public function aplicarFiltros(): void
    {
        $this->filtrosAplicados = [
            'fechaInicio' => $this->filtroFechaInicio,
            'fechaFin' => $this->filtroFechaFin,
            'color' => $this->filtroColorDeposicion,
            'forma' => $this->filtroFormaDeposicion,
            'urgencia' => $this->filtroUrgencia,
        ];

        //Volver a la primera página después de aplicar los filtros
        $this->resetPage();
        
        unset($this->deposiciones);
    }

    //Borrar los filtros aplicados
    public function borrarFiltros(): void
    {
        $this->reset(['filtroFechaInicio', 'filtroFechaFin', 'filtroColorDeposicion', 'filtroFormaDeposicion', 'filtroUrgencia', 'filtrosAplicados']);
        $this->resetPage();
    }

    //Descargar en HTML todas las deposiciones con los filtros aplicados
    public function descargarDeposiciones(): StreamedResponse
    {
        $html = view('DescargarDeposiciones', [
            'deposiciones' => $this->consultaFiltrada()->get(),
        ])->render();

        return response()->streamDownload(
            fn () => print($html),
            'deposiciones-'.now()->format('Y-m-d').'.html',
            ['Content-Type' => 'text/html; charset=UTF-8']
        );
    }

};
?>
<div class="w-full">
    <!-- Cabecera -->
    <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl  font-extrabold tracking-tight text-slate-900 sm:text-4xl">MIS <span class="bg-cyan-300 p-1">DEPOSICIONES</span></h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $this->deposiciones->total() }} {{ $this->deposiciones->total() === 1 ? 'registro' : 'registros' }} en total
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('crearDeposicion') }}" wire:navigate
                class="inline-flex items-center justify-center border-2 border-black gap-2 rounded-xl bg-lime-300 px-5 py-2.5 font-black text-black shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                <flux:icon.plus class="size-4" />
                Nueva deposición
            </a>
            <button wire:click="descargarDeposiciones" 
            class="inline-flex items-center justify-center border-2 border-black gap-2 rounded-xl bg-white px-5 py-2.5 font-black text-black shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                Descargar deposiciones
            </button>
        </div>
    </header>
    
    <!--Filtros -->
    @include('partials.filtros-deposiciones')
    
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @if($this->deposiciones->isEmpty())
            <p class="col-span-full text-center border border-slate-200 rounded-xl p-4 text-slate-500">No hay deposiciones que mostrar.</p>
        @endif
        @foreach($this->deposiciones as $deposicion)
            <div class="flex flex-col gap-4 rounded-3xl border-2 border-black bg-white p-5 shadow-[4px_4px_0_0_#000] transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                <!-- Fecha y hora -->
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-900">{{ $this->formatDate($deposicion->dia) }}</h2>
                    <div class="flex gap-2 text-sm text-gray-600 font-semibold items-center">
                        <p class="">{{ date_format($deposicion->dia, 'd/m/Y') }}</p>
                        <p class="">{{ $deposicion->hora }}</p>
                        <!-- Descripción -->
                        @if($deposicion->descripcion)
                            <button type="button" wire:click="verDescripcion({{ $deposicion->id }})" 
                                title="Ver descripción"
                                class="top-3 right-3 flex size-9 items-center justify-center rounded-full bg-white/90 text-slate-400 shadow-sm ring-1 ring-slate-200 transition hover:bg-sky-500 hover:text-white hover:ring-sky-500 ">
                                <flux:icon.eye class="size-4" />
                            </button>
                        @endif
                        <a href="{{ route('editarDeposicion', $deposicion) }}" wire:navigate
                            title="Editar deposición"
                            class="flex size-9 items-center justify-center rounded-full bg-white/90 text-slate-400 shadow-sm ring-1 ring-slate-200 transition hover:bg-amber-400 hover:text-white hover:ring-amber-400">
                            <flux:icon.pencil class="size-4" />
                        </a>
                        <button type="button"
                            wire:click="borrarDeposicion({{ $deposicion->id }})"
                            wire:confirm="¿Seguro que quieres borrar esta deposición?"
                            title="Borrar deposición"
                            class=" top-3 right-3 flex size-9 items-center justify-center rounded-full bg-white/90 text-slate-400 shadow-sm ring-1 ring-slate-200 transition hover:bg-red-500 hover:text-white hover:ring-red-500">
                            <flux:icon.trash class="size-4" />
                        </button>

                    </div>
                </div>

                <!-- Imagen -->

                <div class=" flex w-full items-center justify-center rounded-2xl border-2 border-black bg-pink-200 p-4">
                    @if($descripcionVisible === $deposicion->id)
                        <p class="h-28 w-full overflow-y-auto overflow-x-hidden break-words text-sm leading-relaxed text-slate-600 whitespace-pre-line">
                            {{ $deposicion->descripcion }}
                        </p>
                    @else
                        <img src="img/forma-bristol/{{$deposicion->color}}/{{ $deposicion->forma->text_images() }}.png" alt="Imagen de la deposición"
                        class="h-28 w-28 rounded-lg object-contain">
                    @endif
                </div>

                <!-- Datos -->
                <div class="grid grid-cols-3 gap-2">
                    <div class="flex flex-col items-center border-2 border-black rounded-xl bg-cyan-200 px-2 py-3 text-center">
                        <p class="text-xs font-medium text-slate-700">FORMA</p>
                        <p class="mt-1 text-sm font-black text-black">{{ $deposicion->forma->label() }}</p>
                    </div>
                    <div class="flex flex-col items-center border-2 border-black rounded-xl bg-violet-200 px-2 py-3 text-center">
                        <p class="text-xs font-medium text-slate-700">COLOR</p>
                        <p class="mt-1 text-sm font-black text-black">{{ $deposicion->color->label() }}</p>
                    </div>
                    <div class="flex flex-col items-center border-2 border-black rounded-xl bg-yellow-300 px-2 py-3 text-center">
                        <p class="text-xs font-medium text-slate-700">URGENCIA</p>
                        <div class="mt-2.5 text-sm flex gap-1">
                            @for($nivel = 1; $nivel <= 4; $nivel++)
                                <span @class([
                                    'size-2 rounded-full',
                                    'bg-black' => $nivel <= $deposicion->nivel_urgencia,
                                    'bg-white border-black border' => $nivel > $deposicion->nivel_urgencia,
                                ])></span>
                            @endfor
                        </div>
                    </div>
                </div>

                
                
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $this->deposiciones->links() }}
    </div>
</div>