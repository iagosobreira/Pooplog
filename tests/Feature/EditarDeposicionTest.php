<?php

use App\Models\Deposicion;
use App\Models\User;
use Livewire\Livewire;

function deposicionParaEditar(User $user): Deposicion
{
    return Deposicion::create([
        'id_usuario' => $user->id,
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
