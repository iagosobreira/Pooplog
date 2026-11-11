
@props([
    'forma' => null,
    'imagen' => null,
    'tipo' => null,
    'value' => null,
])
<!-- Tipo 1 -->
<label class="group cursor-pointer">
    <input class="peer hidden" wire:model="forma" name="bristol" type="radio" value="{{ $value }}"/>
    <div class="flex flex-col items-center rounded-2xl border-2 border-black bg-white p-3 transition-all group-hover:-translate-y-0.5 group-hover:shadow-[3px_3px_0_0_#000] peer-checked:bg-lime-300 peer-checked:shadow-[3px_3px_0_0_#000]">
        <img class="h-20 w-20 rounded-lg object-contain" src="{{ asset($imagen) }}"/>
        <span class="text-center text-[13px] font-black leading-tight text-black">{{ $tipo }}<br/><span class="text-black/70 font-medium 
        @if($value==='Ideal') px-2 mt-0.5 inline-block rounded-full bg-pink-300 @endif ">{{ $forma }}</span></span>
    </div>
</label>