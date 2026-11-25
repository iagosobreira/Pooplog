<?php

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

function crearDeposicionCalendario(User $user, string $dia, string $color = 'Marron', string $hora = '09:00', string $forma = 'Ideal'): Deposicion
{
    return Deposicion::create([
        'id_usuario' => $user->id,
        'dia' => $dia,
        'hora' => $hora,
        'nivel_urgencia' => 2,
        'forma' => $forma,
        'color' => $color,
    ]);
}

function diaCalendario(array $dias, string $fecha): ?array
{
    return collect($dias)->firstWhere('fecha', $fecha);
}

beforeEach(function () {
    Carbon::setTestNow('2026-10-16');
    $this->user = User::factory()->create();
});

test('los invitados son redirigidos al login', function () {
    $this->get('/calendario')->assertRedirect('/login');
});

test('los usuarios autenticados pueden ver el calendario', function () {
    $this->actingAs($this->user)->get('/calendario')->assertOk();
});

test('el calendario empieza en lunes y contiene todos los días del mes', function () {
    $this->actingAs($this->user);

    $dias = collect(Livewire::test('calendario-deposicion')->instance()->dias);

    expect($dias->count() % 7)->toBe(0)
        ->and(Carbon::parse($dias->first()['fecha'])->isMonday())->toBeTrue()
        ->and(Carbon::parse($dias->last()['fecha'])->isSunday())->toBeTrue()
        ->and($dias->where('delMes', true))->toHaveCount(31);
});

test('cuenta las deposiciones por día y lista sus deposiciones con color y forma', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-10-05', 'Marron', '20:00');
    crearDeposicionCalendario($this->user, '2026-10-05', 'Verde', '08:00', 'Blanda');
    crearDeposicionCalendario($this->user, '2026-10-05', 'Verde', '12:00', 'Blanda');

    $dias = Livewire::test('calendario-deposicion')->instance()->dias;

    $dia = diaCalendario($dias, '2026-10-05');

    expect($dia['deposiciones'])->toHaveCount(3)
        ->and($dia['deposiciones'][0]->color)->toBe(ColorDeposicion::Verde)
        ->and($dia['deposiciones'][0]->forma)->toBe(FormaDeposicion::Blanda)
        ->and($dia['deposiciones'][2]->forma)->toBe(FormaDeposicion::Ideal)
        ->and(diaCalendario($dias, '2026-10-06')['deposiciones'])->toBeEmpty();
});

test('un día con más de tres deposiciones muestra dos y el resto como "+N más"', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-10-05', 'Verde', '08:00', 'Blanda');
    crearDeposicionCalendario($this->user, '2026-10-05', 'Verde', '10:00', 'Pastosa');
    foreach (['12:00', '14:00', '16:00'] as $hora) {
        crearDeposicionCalendario($this->user, '2026-10-05', 'Verde', $hora, 'Liquida');
    }

    Livewire::test('calendario-deposicion')
        ->assertSeeHtml('+3<span class="hidden sm:inline"> más</span>')
        ->assertSee('Trozos blandos')
        ->assertSee('Pastosa')
        ->assertDontSee('Acuosa');
});

test('un día con tres deposiciones las muestra todas', function () {
    $this->actingAs($this->user);

    foreach (['08:00', '10:00', '12:00'] as $hora) {
        crearDeposicionCalendario($this->user, '2026-10-05', 'Verde', $hora);
    }

    Livewire::test('calendario-deposicion')->assertDontSee('más</span>', false);
});

test('solo cuenta las deposiciones del usuario autenticado', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-10-05');
    crearDeposicionCalendario(User::factory()->create(), '2026-10-05');

    $dias = Livewire::test('calendario-deposicion')->instance()->dias;

    expect(diaCalendario($dias, '2026-10-05')['deposiciones'])->toHaveCount(1);
});

test('cambiar de mes muestra el mes anterior y limpia la selección', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-09-10');

    $componente = Livewire::test('calendario-deposicion')
        ->call('seleccionarDia', '2026-10-05')
        ->call('reducirMes')
        ->assertSet('diaSeleccionado', null);

    expect($componente->get('mesSeleccionado')->format('Y-m'))->toBe('2026-09')
        ->and(diaCalendario($componente->instance()->dias, '2026-09-10')['deposiciones'])->toHaveCount(1);
});

test('no se puede navegar más allá del mes actual', function () {
    $this->actingAs($this->user);

    Livewire::test('calendario-deposicion')
        ->call('aumentarMes')
        ->assertSet('mesSeleccionado', fn (Carbon $mes) => $mes->format('Y-m') === '2026-10');
});

test('seleccionar un día muestra sus deposiciones y volver a pulsarlo lo deselecciona', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-10-05', 'Marron', '08:30');
    crearDeposicionCalendario($this->user, '2026-10-06');

    $componente = Livewire::test('calendario-deposicion')
        ->call('seleccionarDia', '2026-10-05')
        ->assertSet('diaSeleccionado', '2026-10-05')
        ->assertSee('08:30');

    expect($componente->instance()->deposicionesDia)->toHaveCount(1);

    $componente->call('seleccionarDia', '2026-10-05')
        ->assertSet('diaSeleccionado', null);
});

test('no se pueden seleccionar días futuros ni de otro mes', function () {
    $this->actingAs($this->user);

    Livewire::test('calendario-deposicion')
        ->call('seleccionarDia', '2026-10-20')
        ->assertSet('diaSeleccionado', null)
        ->call('seleccionarDia', '2026-09-30')
        ->assertSet('diaSeleccionado', null);
});

test('al volver al mes actual se muestran sus deposiciones', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-10-05');

    $componente = Livewire::test('calendario-deposicion')
        ->call('reducirMes')
        ->call('aumentarMes');

    expect($componente->get('mesSeleccionado')->format('Y-m'))->toBe('2026-10')
        ->and(diaCalendario($componente->instance()->dias, '2026-10-05')['deposiciones'])->toHaveCount(1);
});

test('el popup del día se abre al seleccionarlo y se cierra con cerrarDetalle', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-10-05', 'Marron', '08:30');

    Livewire::test('calendario-deposicion')
        ->assertDontSee('role="dialog"', false)
        ->call('seleccionarDia', '2026-10-05')
        ->assertSee('role="dialog"', false)
        ->assertSee('Lunes 05 de octubre')
        ->call('cerrarDetalle')
        ->assertSet('diaSeleccionado', null)
        ->assertDontSee('role="dialog"', false);
});

test('incluye las deposiciones del primer y del último día del mes', function () {
    $this->actingAs($this->user);

    crearDeposicionCalendario($this->user, '2026-09-01');
    crearDeposicionCalendario($this->user, '2026-09-30');
    crearDeposicionCalendario($this->user, '2026-10-01');

    $componente = Livewire::test('calendario-deposicion')->call('reducirMes');
    $dias = $componente->instance()->dias;

    expect(diaCalendario($dias, '2026-09-01')['deposiciones'])->toHaveCount(1)
        ->and(diaCalendario($dias, '2026-09-30')['deposiciones'])->toHaveCount(1)
        ->and($componente->instance()->totalMes)->toBe(2);
});
