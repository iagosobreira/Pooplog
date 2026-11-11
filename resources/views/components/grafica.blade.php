@props([
    'tipo' => 'bar',
    'datos',
    'titulo' => '',
    'leyenda' => false,
    'color' => '#0ea4e9'
])

<div
    wire:ignore
    {{ $attributes->merge(['class' => 'relative h-64 ']) }}
    x-data="{ datos: @js($datos) }"
    x-init="
        new Chart($refs.lienzo, {
            type: @js($tipo),
            data: {
                labels: datos.etiquetas,
                datasets: [{
                    label: 'Deposiciones',
                    data: datos.valores,
                    backgroundColor: datos.colores ?? @js($color),
                    borderRadius: 4,
                    borderColor: '#000',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: @js($leyenda ? ['display' => true, 'position' => 'left'] : ['display' => false]),
                    title: { display: true, text: @js($titulo) },

                },
                scales: @js($tipo === 'bar' ? [
                    'x' => ['grid' => ['display' => false]],
                    'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'grid' => ['display' => false]],
                ] : (object) []),
            },
        })
    "
>
    <canvas x-ref="lienzo"></canvas>
</div>