<?php

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use App\Models\User;
use Livewire\Livewire;

function deposicionParaEditar(User $user): Deposicion
{
    return Deposicion::factory()->deUsuario($user)->create([
        'dia' => '2026-10-01',
        'hora' => '09:00',
        'nivel_urgencia' => 2,
        'forma' => 'Ideal',
        'color' => 'Marron',
        'descripcion' => 'original',
    ]);
}

test('el usuario puede editar su deposición', function () {
    $user = User::factory()->create();
    $deposicion = deposicionParaEditar($user);

    $this->actingAs($user)
        ->get(route('editarDeposicion', $deposicion))
        ->assertOk();

    Livewire::test('crear-deposicion', ['deposicion' => $deposicion])
        ->assertSet('dia', '2026-10-01')
        ->assertSet('descripcion', 'original')
        ->set('color', 'Verde')
        ->set('descripcion', 'editada')
        ->call('guardarDeposicion')
        ->assertRedirect(route('verDeposiciones'));

    $deposicion->refresh();

    expect($deposicion->color->value)->toBe('Verde')
        ->and($deposicion->descripcion)->toBe('editada')
        ->and(Deposicion::count())->toBe(1);
});

test('un usuario no puede editar la deposición de otro', function () {
    $deposicion = deposicionParaEditar(User::factory()->create());

    $this->actingAs(User::factory()->create())
        ->get(route('editarDeposicion', $deposicion))
        ->assertForbidden();
});

test('los invitados son redirigidos al login al editar', function () {
    $deposicion = deposicionParaEditar(User::factory()->create());

    $this->get(route('editarDeposicion', $deposicion))
        ->assertRedirect(route('login'));
});

test('editar una deposición que no existe devuelve 404', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('editarDeposicion', 999))
        ->assertNotFound();
});

test('al editar se cargan todos los campos con la hora en formato H:i', function () {
    $user = User::factory()->create();
    $deposicion = deposicionParaEditar($user);
    $this->actingAs($user);

    Livewire::test('crear-deposicion', ['deposicion' => $deposicion->fresh()])
        ->assertSet('dia', '2026-10-01')
        ->assertSet('hora', '09:00')
        ->assertSet('nivel_urgencia', 2)
        ->assertSet('forma', 'Ideal')
        ->assertSet('color', 'Marron')
        ->assertSet('descripcion', 'original');
});

test('editar actualiza todos los campos, deja el mensaje flash y no cambia el dueño', function () {
    $user = User::factory()->create();
    $deposicion = deposicionParaEditar($user);
    $this->actingAs($user);

    Livewire::test('crear-deposicion', ['deposicion' => $deposicion])
        ->set('dia', '2026-10-02')
        ->set('hora', '18:15')
        ->set('nivel_urgencia', 4)
        ->set('forma', 'Pastosa')
        ->set('color', 'Amarilla')
        ->call('guardarDeposicion')
        ->assertHasNoErrors();

    $deposicion->refresh();

    expect($deposicion->id_usuario)->toBe($user->id)
        ->and($deposicion->dia->toDateString())->toBe('2026-10-02')
        ->and(substr($deposicion->hora, 0, 5))->toBe('18:15')
        ->and($deposicion->nivel_urgencia)->toBe(4)
        ->and($deposicion->forma)->toBe(FormaDeposicion::Pastosa)
        ->and($deposicion->color)->toBe(ColorDeposicion::Amarilla)
        ->and(session('mensaje'))->toBe('Deposición actualizada con éxito.');
});

test('al editar también se validan los campos', function () {
    $user = User::factory()->create();
    $deposicion = deposicionParaEditar($user);
    $this->actingAs($user);

    Livewire::test('crear-deposicion', ['deposicion' => $deposicion])
        ->set('nivel_urgencia', 9)
        ->set('dia', '')
        ->call('guardarDeposicion')
        ->assertHasErrors(['nivel_urgencia' => 'max', 'dia' => 'required']);

    expect($deposicion->fresh()->nivel_urgencia)->toBe(2);
});
