<?php

use App\Models\Deposicion;
use App\Models\User;
use Livewire\Livewire;

function crearDeposicion(User $user, array $atributos = []): Deposicion
{
    return Deposicion::create([
        'id_usuario' => $user->id,
        'dia' => '2026-10-01',
        'hora' => '09:00',
        'nivel_urgencia' => 2,
        'forma' => 'Ideal',
        'color' => 'Marron',
        'descripcion' => null,
        ...$atributos,
    ]);
}

test('descarga en HTML todas las deposiciones filtradas del usuario, no solo la página actual', function () {
    $user = User::factory()->create();
    $otroUsuario = User::factory()->create();

    foreach (range(1, 7) as $dia) {
        crearDeposicion($user, ['dia' => "2026-10-0{$dia}", 'descripcion' => "nota-{$dia}"]);
    }
    crearDeposicion($user, ['dia' => '2026-09-01', 'descripcion' => 'fuera-del-filtro']);
    crearDeposicion($otroUsuario, ['dia' => '2026-10-03', 'descripcion' => 'de-otro-usuario']);

    $this->actingAs($user);

    Livewire::test('ver-deposicion')
        ->set('filtroFechaInicio', '2026-10-01')
        ->call('aplicarFiltros')
        ->call('descargarDeposiciones')
        ->assertFileDownloaded('deposiciones-'.now()->format('Y-m-d').'.html');

    $html = Livewire::test('ver-deposicion')
        ->set('filtroFechaInicio', '2026-10-01')
        ->call('aplicarFiltros')
        ->instance()
        ->descargarDeposiciones();

    ob_start();
    $html->sendContent();
    $contenido = ob_get_clean();

    foreach (range(1, 7) as $dia) {
        expect($contenido)->toContain("nota-{$dia}");
    }
    expect($contenido)
        ->not->toContain('fuera-del-filtro')
        ->not->toContain('de-otro-usuario');
});
