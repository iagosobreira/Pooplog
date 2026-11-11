<?php

use App\Models\Deposicion;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

function crearDeposicionResumen(User $user, string $dia): Deposicion
{
    return Deposicion::create([
        'id_usuario' => $user->id,
        'dia' => $dia,
        'hora' => '09:00',
        'nivel_urgencia' => 2,
        'forma' => 'Ideal',
        'color' => 'Marron',
    ]);
}

beforeEach(function () {
    Carbon::setTestNow('2026-10-16');
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('la gráfica mensual muestra el mes anterior al navegar hacia atrás', function () {
    crearDeposicionResumen($this->user, '2026-10-05');
    crearDeposicionResumen($this->user, '2026-09-10');
    crearDeposicionResumen($this->user, '2026-09-10');

    $componente = Livewire::test('resumen-deposicion')->call('reducirMes');

    $grafica = $componente->instance()->obtenerGraficaMensual;

    expect($componente->get('mesSeleccionado')->format('Y-m'))->toBe('2026-09')
        ->and($grafica['valores'])->toHaveCount(30)
        ->and($grafica['valores'][9])->toBe(2)
        ->and(array_sum($grafica['valores']))->toBe(2);
});

test('la gráfica anual muestra el año anterior al navegar hacia atrás', function () {
    crearDeposicionResumen($this->user, '2026-03-01');
    crearDeposicionResumen($this->user, '2025-07-15');

    $componente = Livewire::test('resumen-deposicion')->call('reducirAnnio');

    $grafica = $componente->instance()->obtenerGraficaAnual;

    expect($componente->get('anioSeleccionado'))->toBe(2025)
        ->and($grafica['valores'][6])->toBe(1)
        ->and(array_sum($grafica['valores']))->toBe(1);
});

test('no se puede navegar más allá del mes y año actuales', function () {
    Livewire::test('resumen-deposicion')
        ->call('aumentarMes')
        ->call('aumentarAnnio')
        ->assertSet('mesSeleccionado', fn (Carbon $mes) => $mes->format('Y-m') === '2026-10')
        ->assertSet('anioSeleccionado', 2026);
});

test('cambiar de mes un día 31 no se salta ningún mes', function () {
    Carbon::setTestNow('2026-03-31');

    Livewire::test('resumen-deposicion')
        ->call('reducirMes')
        ->assertSet('mesSeleccionado', fn (Carbon $mes) => $mes->format('Y-m') === '2026-02')
        ->call('aumentarMes')
        ->assertSet('mesSeleccionado', fn (Carbon $mes) => $mes->format('Y-m') === '2026-03');
});
