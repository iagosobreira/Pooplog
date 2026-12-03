<?php

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

function crearDeposicionResumen(User $user, string $dia, array $atributos = []): Deposicion
{
    return Deposicion::factory()->deUsuario($user)->create(['dia' => $dia, ...$atributos]);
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

test('la gráfica de colores cuenta las deposiciones de cada color con su etiqueta y su hex', function () {
    crearDeposicionResumen($this->user, '2026-10-01', ['color' => 'Verde']);
    crearDeposicionResumen($this->user, '2026-10-02', ['color' => 'Verde']);
    crearDeposicionResumen($this->user, '2026-10-03', ['color' => 'Roja']);

    $grafica = Livewire::test('resumen-deposicion')->instance()->obtenerGraficaColores;
    $colores = collect(ColorDeposicion::cases());
    $valores = array_combine($colores->map->value->all(), $grafica['valores']);

    expect($grafica['etiquetas'])->toBe($colores->map->label()->all())
        ->and($grafica['colores'])->toBe($colores->map->hex()->all())
        ->and($valores['Verde'])->toBe(2)
        ->and($valores['Roja'])->toBe(1)
        ->and(array_sum($grafica['valores']))->toBe(3);
});

test('la deposición habitual es la forma más frecuente', function () {
    crearDeposicionResumen($this->user, '2026-10-01', ['forma' => 'Liquida']);
    crearDeposicionResumen($this->user, '2026-10-02', ['forma' => 'Liquida']);
    crearDeposicionResumen($this->user, '2026-10-03', ['forma' => 'Ideal']);

    expect(Livewire::test('resumen-deposicion')->instance()->obtenerDeposicionHabitual)
        ->toBe(FormaDeposicion::Liquida);
});

test('sin deposiciones no hay deposición habitual y la página se muestra igual', function () {
    $componente = Livewire::test('resumen-deposicion')->assertOk();

    expect($componente->instance()->obtenerDeposicionHabitual)->toBeNull()
        ->and(array_sum($componente->instance()->obtenerGraficaMensual['valores']))->toBe(0);

    $this->get(route('resumen'))->assertOk();
});

test('la gráfica anual tiene 12 meses y no mezcla el mismo mes de otro año', function () {
    crearDeposicionResumen($this->user, '2026-01-10');
    crearDeposicionResumen($this->user, '2026-01-20');
    crearDeposicionResumen($this->user, '2025-01-15');
    crearDeposicionResumen($this->user, '2026-10-01');

    $grafica = Livewire::test('resumen-deposicion')->instance()->obtenerGraficaAnual;

    expect($grafica['etiquetas'])->toHaveCount(12)
        ->and($grafica['valores'])->toHaveCount(12)
        ->and($grafica['valores'][0])->toBe(2)
        ->and($grafica['valores'][9])->toBe(1)
        ->and(array_sum($grafica['valores']))->toBe(3);
});

test('las gráficas solo cuentan las deposiciones del usuario autenticado', function () {
    $otro = User::factory()->create();
    crearDeposicionResumen($this->user, '2026-10-05', ['color' => 'Verde']);
    crearDeposicionResumen($otro, '2026-10-05', ['color' => 'Verde', 'forma' => 'Liquida']);
    crearDeposicionResumen($otro, '2026-10-06', ['color' => 'Roja', 'forma' => 'Liquida']);

    $componente = Livewire::test('resumen-deposicion')->instance();

    expect(array_sum($componente->obtenerGraficaMensual['valores']))->toBe(1)
        ->and(array_sum($componente->obtenerGraficaAnual['valores']))->toBe(1)
        ->and(array_sum($componente->obtenerGraficaColores['valores']))->toBe(1)
        ->and($componente->obtenerDeposicionHabitual)->toBe(FormaDeposicion::Ideal);
});

test('se puede volver hacia delante después de retroceder', function () {
    Livewire::test('resumen-deposicion')
        ->call('reducirMes')
        ->call('reducirMes')
        ->call('aumentarMes')
        ->assertSet('mesSeleccionado', fn (Carbon $mes) => $mes->format('Y-m') === '2026-09')
        ->call('reducirAnnio')
        ->call('reducirAnnio')
        ->call('aumentarAnnio')
        ->assertSet('anioSeleccionado', 2025);
});
