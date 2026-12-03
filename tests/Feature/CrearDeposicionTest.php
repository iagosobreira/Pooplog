<?php

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    Carbon::setTestNow('2026-10-16 08:30:00');
});

test('los invitados son redirigidos al login', function () {
    $this->get(route('crearDeposicion'))->assertRedirect(route('login'));
});

test('los usuarios autenticados pueden ver el formulario', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('crearDeposicion'))
        ->assertOk();
});

test('el formulario empieza con la fecha y hora actuales y valores por defecto', function () {
    $this->actingAs(User::factory()->create());

    // mount() usa date(), que no respeta Carbon::setTestNow, así que se compara con la fecha real
    Livewire::test('crear-deposicion')
        ->assertSet('dia', date('Y-m-d'))
        ->assertSet('hora', fn ($hora) => preg_match('/^\d{2}:\d{2}$/', $hora) === 1)
        ->assertSet('nivel_urgencia', 1)
        ->assertSet('forma', 'Ideal')
        ->assertSet('color', 'Marron')
        ->assertSet('deposicion', null)
        ->assertSet('formas', FormaDeposicion::cases())
        ->assertSet('colores', ColorDeposicion::cases());
});

test('guardar crea la deposición del usuario autenticado y redirige al listado', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test('crear-deposicion')
        ->set('dia', '2026-10-15')
        ->set('hora', '21:45')
        ->set('nivel_urgencia', 4)
        ->set('forma', 'Liquida')
        ->set('color', 'Verde')
        ->set('descripcion', 'tras la cena')
        ->call('guardarDeposicion')
        ->assertHasNoErrors()
        ->assertRedirect(route('verDeposiciones'));

    $deposicion = Deposicion::sole();

    expect($deposicion->id_usuario)->toBe($user->id)
        ->and($deposicion->dia->toDateString())->toBe('2026-10-15')
        ->and(substr($deposicion->hora, 0, 5))->toBe('21:45')
        ->and($deposicion->nivel_urgencia)->toBe(4)
        ->and($deposicion->forma)->toBe(FormaDeposicion::Liquida)
        ->and($deposicion->color)->toBe(ColorDeposicion::Verde)
        ->and($deposicion->descripcion)->toBe('tras la cena')
        ->and(session('mensaje'))->toBe('Deposición registrada con éxito.');
});

test('la descripción es opcional', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('crear-deposicion')
        ->call('guardarDeposicion')
        ->assertHasNoErrors();

    expect(Deposicion::sole()->descripcion)->toBeNull();
});

test('valida los campos obligatorios y el formato', function (string $campo, mixed $valor, string $regla) {
    $this->actingAs(User::factory()->create());

    Livewire::test('crear-deposicion')
        ->set($campo, $valor)
        ->call('guardarDeposicion')
        ->assertHasErrors([$campo => $regla]);

    expect(Deposicion::count())->toBe(0);
})->with([
    'día vacío' => ['dia', '', 'required'],
    'día no es fecha' => ['dia', 'no-es-una-fecha', 'date'],
    'hora vacía' => ['hora', '', 'required'],
    'urgencia vacía' => ['nivel_urgencia', '', 'required'],
    'urgencia menor que 1' => ['nivel_urgencia', 0, 'min'],
    'urgencia mayor que 5' => ['nivel_urgencia', 6, 'max'],
    'urgencia no entera' => ['nivel_urgencia', 'mucha', 'integer'],
]);

test('acepta todos los niveles de urgencia del 1 al 5', function (int $nivel) {
    $this->actingAs(User::factory()->create());

    Livewire::test('crear-deposicion')
        ->set('nivel_urgencia', $nivel)
        ->call('guardarDeposicion')
        ->assertHasNoErrors();

    expect(Deposicion::sole()->nivel_urgencia)->toBe($nivel);
})->with([1, 2, 3, 4, 5]);

test('rechaza una forma o un color que no existen en el enum', function (string $campo) {
    $this->actingAs(User::factory()->create());

    Livewire::test('crear-deposicion')
        ->set($campo, 'Inventado')
        ->call('guardarDeposicion')
        ->assertHasErrors([$campo]);

    expect(Deposicion::count())->toBe(0);
})->with(['forma', 'color']);
