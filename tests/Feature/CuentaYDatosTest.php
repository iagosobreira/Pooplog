<?php

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Volt\Volt;

test('las rutas privadas redirigen a los invitados al login', function (string $ruta) {
    $this->get($ruta)->assertRedirect(route('login'));
})->with([
    '/resumen',
    '/crear-deposicion',
    '/ver-deposicion',
    '/calendario',
    '/settings/profile',
    '/settings/password',
    '/settings/appearance',
]);

test('un usuario autenticado puede abrir todas las páginas privadas', function (string $ruta) {
    $this->actingAs(User::factory()->create())
        ->get($ruta)
        ->assertOk();
})->with([
    '/resumen',
    '/crear-deposicion',
    '/ver-deposicion',
    '/calendario',
    '/settings/profile',
    '/settings/password',
    '/settings/appearance',
]);

test('/settings redirige al perfil', function () {
    $this->actingAs(User::factory()->create())
        ->get('/settings')
        ->assertRedirect('/settings/profile');
});

test('el usuario puede cerrar sesión', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect('/');

    $this->assertGuest();
});

test('al borrar la cuenta se borran en cascada sus deposiciones', function () {
    $user = User::factory()->create(['password' => 'password']);
    $otro = User::factory()->create();
    Deposicion::factory()->count(3)->deUsuario($user)->create();
    $ajena = Deposicion::factory()->deUsuario($otro)->create();

    $this->actingAs($user);

    Volt::test('settings.delete-user-form')
        ->set('password', 'password')
        ->call('deleteUser')
        ->assertHasNoErrors();

    expect(Deposicion::where('id_usuario', $user->id)->count())->toBe(0)
        ->and(Deposicion::find($ajena->id))->not->toBeNull();
});

test('el modelo convierte dia a fecha y forma y color a sus enums', function () {
    $deposicion = Deposicion::factory()->create([
        'dia' => '2026-10-05',
        'forma' => 'Grumosa',
        'color' => 'Negra',
    ])->fresh();

    expect($deposicion->dia)->toBeInstanceOf(Carbon::class)
        ->and($deposicion->dia->toDateString())->toBe('2026-10-05')
        ->and($deposicion->forma)->toBe(FormaDeposicion::Grumosa)
        ->and($deposicion->color)->toBe(ColorDeposicion::Negra);
});

test('la migración renombra Bolitas_duras a Trozos_duros y se puede revertir', function () {
    $deposicion = Deposicion::factory()->create();
    DB::table('deposiciones')->where('id', $deposicion->id)->update(['forma' => 'Bolitas_duras']);

    $migracion = require database_path('migrations/2026_11_13_000000_rename_bolitas_duras_forma.php');

    $migracion->up();
    expect(DB::table('deposiciones')->where('id', $deposicion->id)->value('forma'))->toBe('Trozos_duros');

    $migracion->down();
    expect(DB::table('deposiciones')->where('id', $deposicion->id)->value('forma'))->toBe('Bolitas_duras');
});
