@props([
    'color' => '',
    'textoColor' => null,
    'value' => ''
    ])


<label class="flex cursor-pointer flex-col items-center gap-2">
    <input wire:model="color" class="peer hidden" name="color" type="radio" value="{{ $value }}"/>
    <div style="background-color: {{ $color }}" class="h-12 w-12 border-black border-1 rounded-full shadow-inner ring-offset-1 ring-offset-black 
    transition-all hover:scale-110 peer-checked:border-2 peer-checked:ring-offset-2 peer-checked:ring-offset-white peer-checked:scale-110 peer-checked:ring-4 peer-checked:ring-black">
    </div>
    <span class=" text-xs font-medium text-slate-600">{{ $textoColor ?? $value }}</span>
</label>