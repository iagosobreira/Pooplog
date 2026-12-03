<?php

use App\Models\Deposicion;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

function deposicionDe(User $user, array $atributos = []): Deposicion
{
    return Deposicion::factory()->deUsuario($user)->create($atributos);
}

// Descripciones de las deposiciones de la página actual, en el orden en que se muestran
function descripcionesListadas($componente): array
{
    return $componente->instance()->deposiciones->pluck('descripcion')->all();
}

test('los invitados son redirigidos al login', function () {
    auth()->logout();

    $this->get(route('verDeposiciones'))->assertRedirect(route('login'));
});

test('los usuarios autenticados pueden ver el listado', function () {
    $this->get(route('verDeposiciones'))->assertOk();
});

test('solo lista las deposiciones del usuario autenticado', function () {
    deposicionDe($this->user, ['descripcion' => 'mia']);
    deposicionDe(User::factory()->create(), ['descripcion' => 'ajena']);

    $componente = Livewire::test('ver-deposicion');

    expect(descripcionesListadas($componente))->toBe(['mia']);
});

test('ordena por día y hora de más reciente a más antigua', function () {
    deposicionDe($this->user, ['dia' => '2026-10-01', 'hora' => '20:00', 'descripcion' => 'dia1-tarde']);
    deposicionDe($this->user, ['dia' => '2026-10-03', 'hora' => '08:00', 'descripcion' => 'dia3']);
    deposicionDe($this->user, ['dia' => '2026-10-01', 'hora' => '07:00', 'descripcion' => 'dia1-manana']);

    expect(descripcionesListadas(Livewire::test('ver-deposicion')))
        ->toBe(['dia3', 'dia1-tarde', 'dia1-manana']);
});

test('pagina de 6 en 6', function () {
    foreach (range(1, 7) as $dia) {
        deposicionDe($this->user, ['dia' => "2026-10-0{$dia}", 'descripcion' => "nota-{$dia}"]);
    }

    $componente = Livewire::test('ver-deposicion');

    expect(descripcionesListadas($componente))->toHaveCount(6)
        ->not->toContain('nota-1');

    $componente->call('gotoPage', 2);

    expect(descripcionesListadas($componente))->toBe(['nota-1']);
});

test('filtra por cada criterio por separado', function (string $propiedad, mixed $valor, array $esperadas) {
    deposicionDe($this->user, ['dia' => '2026-10-01', 'color' => 'Marron', 'forma' => 'Ideal', 'nivel_urgencia' => 1, 'descripcion' => 'a']);
    deposicionDe($this->user, ['dia' => '2026-10-05', 'color' => 'Verde', 'forma' => 'Liquida', 'nivel_urgencia' => 3, 'descripcion' => 'b']);
    deposicionDe($this->user, ['dia' => '2026-10-10', 'color' => 'Roja', 'forma' => 'Grumosa', 'nivel_urgencia' => 5, 'descripcion' => 'c']);

    $componente = Livewire::test('ver-deposicion')
        ->set($propiedad, $valor)
        ->call('aplicarFiltros');

    expect(descripcionesListadas($componente))->toBe($esperadas);
})->with([
    'fecha inicio (incluida)' => ['filtroFechaInicio', '2026-10-05', ['c', 'b']],
    'fecha fin (incluida)' => ['filtroFechaFin', '2026-10-05', ['b', 'a']],
    'color' => ['filtroColorDeposicion', 'Verde', ['b']],
    'forma' => ['filtroFormaDeposicion', 'Grumosa', ['c']],
    'urgencia' => ['filtroUrgencia', 1, ['a']],
]);

test('combina el rango de fechas con los extremos incluidos', function () {
    foreach (['2026-09-30', '2026-10-01', '2026-10-15', '2026-10-31', '2026-11-01'] as $dia) {
        deposicionDe($this->user, ['dia' => $dia, 'descripcion' => $dia]);
    }

    $componente = Livewire::test('ver-deposicion')
        ->set('filtroFechaInicio', '2026-10-01')
        ->set('filtroFechaFin', '2026-10-31')
        ->call('aplicarFiltros');

    expect(descripcionesListadas($componente))->toBe(['2026-10-31', '2026-10-15', '2026-10-01']);
});

test('los filtros no se aplican hasta llamar a aplicarFiltros', function () {
    deposicionDe($this->user, ['color' => 'Marron', 'descripcion' => 'marron']);
    deposicionDe($this->user, ['color' => 'Verde', 'descripcion' => 'verde']);

    $componente = Livewire::test('ver-deposicion')
        ->set('filtroColorDeposicion', 'Verde');

    expect(descripcionesListadas($componente))->toHaveCount(2);
});

test('aplicar filtros vuelve a la primera página', function () {
    foreach (range(1, 7) as $dia) {
        deposicionDe($this->user, ['dia' => "2026-10-0{$dia}"]);
    }

    $componente = Livewire::test('ver-deposicion')
        ->call('gotoPage', 2)
        ->set('filtroColorDeposicion', 'Marron')
        ->call('aplicarFiltros');

    expect($componente->instance()->getPage())->toBe(1);
});

test('borrar filtros resetea los campos y vuelve a la primera página', function () {
    foreach (range(1, 7) as $dia) {
        deposicionDe($this->user, ['dia' => "2026-10-0{$dia}", 'color' => $dia === 1 ? 'Verde' : 'Marron']);
    }

    $componente = Livewire::test('ver-deposicion')
        ->set('filtroFechaInicio', '2026-10-01')
        ->set('filtroFechaFin', '2026-10-31')
        ->set('filtroColorDeposicion', 'Marron')
        ->set('filtroFormaDeposicion', 'Ideal')
        ->set('filtroUrgencia', 2)
        ->call('aplicarFiltros')
        ->call('gotoPage', 2)
        ->call('borrarFiltros')
        ->assertSet('filtroFechaInicio', null)
        ->assertSet('filtroFechaFin', null)
        ->assertSet('filtroColorDeposicion', null)
        ->assertSet('filtroFormaDeposicion', null)
        ->assertSet('filtroUrgencia', null)
        ->assertSet('filtrosAplicados', []);

    expect($componente->instance()->getPage())->toBe(1)
        ->and($componente->instance()->deposiciones->total())->toBe(7);
});

test('el usuario puede borrar su deposición', function () {
    $deposicion = deposicionDe($this->user, ['descripcion' => 'a-borrar']);
    deposicionDe($this->user, ['descripcion' => 'se-queda']);

    $componente = Livewire::test('ver-deposicion')
        ->call('borrarDeposicion', $deposicion->id);

    expect(Deposicion::find($deposicion->id))->toBeNull()
        ->and(descripcionesListadas($componente))->toBe(['se-queda']);
});

test('un usuario no puede borrar la deposición de otro', function () {
    $ajena = deposicionDe(User::factory()->create());

    Livewire::test('ver-deposicion')->call('borrarDeposicion', $ajena->id);

    expect(Deposicion::find($ajena->id))->not->toBeNull();
});

test('al borrar la última deposición de una página vuelve a la anterior', function () {
    foreach (range(1, 7) as $dia) {
        deposicionDe($this->user, ['dia' => "2026-10-0{$dia}", 'descripcion' => "nota-{$dia}"]);
    }
    $ultima = Deposicion::where('descripcion', 'nota-1')->sole();

    $componente = Livewire::test('ver-deposicion')
        ->call('gotoPage', 2)
        ->call('borrarDeposicion', $ultima->id);

    expect($componente->instance()->getPage())->toBe(1)
        ->and(descripcionesListadas($componente))->toHaveCount(6);
});

test('verDescripcion abre la descripción y al pulsar de nuevo la cierra', function () {
    $deposicion = deposicionDe($this->user, ['descripcion' => 'texto']);

    Livewire::test('ver-deposicion')
        ->call('verDescripcion', $deposicion->id)
        ->assertSet('descripcionVisible', $deposicion->id)
        ->call('verDescripcion', $deposicion->id)
        ->assertSet('descripcionVisible', null);
});

test('formatDate devuelve el día de la semana en español con mayúscula', function () {
    $componente = Livewire::test('ver-deposicion');

    expect($componente->instance()->formatDate('2026-10-05'))->toBe('Lunes')
        ->and($componente->instance()->formatDate('2026-10-11'))->toBe('Domingo');
});
