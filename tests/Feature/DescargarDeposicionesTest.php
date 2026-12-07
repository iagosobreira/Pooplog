<?php

use App\Models\Deposicion;
use App\Models\User;
use Livewire\Livewire;

function crearDeposicion(User $user, array $atributos = []): Deposicion
{
    return Deposicion::factory()->deUsuario($user)->create($atributos);
}

// Devuelve el HTML que se descargaría con los filtros indicados
function contenidoDescarga(array $filtros = []): string
{
    $componente = Livewire::test('ver-deposicion');

    foreach ($filtros as $propiedad => $valor) {
        $componente->set($propiedad, $valor);
    }

    $respuesta = $componente->call('aplicarFiltros')->instance()->descargarDeposiciones();

    ob_start();
    $respuesta->sendContent();

    return ob_get_clean();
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

    $contenido = contenidoDescarga(['filtroFechaInicio' => '2026-10-01']);

    foreach (range(1, 7) as $dia) {
        expect($contenido)->toContain("nota-{$dia}");
    }
    expect($contenido)
        ->not->toContain('fuera-del-filtro')
        ->not->toContain('de-otro-usuario');
});

test('sin filtros descarga todas las deposiciones del usuario', function () {
    $user = User::factory()->create();
    crearDeposicion($user, ['dia' => '2025-01-01', 'descripcion' => 'antigua']);
    crearDeposicion($user, ['dia' => '2026-10-01', 'descripcion' => 'reciente']);

    $this->actingAs($user);

    expect(contenidoDescarga())->toContain('antigua')->toContain('reciente');
});

test('aplica los filtros de color, forma y urgencia a la descarga', function (string $propiedad, mixed $valor) {
    $user = User::factory()->create();
    crearDeposicion($user, ['color' => 'Verde', 'forma' => 'Liquida', 'nivel_urgencia' => 4, 'descripcion' => 'coincide']);
    crearDeposicion($user, ['color' => 'Marron', 'forma' => 'Ideal', 'nivel_urgencia' => 1, 'descripcion' => 'no-coincide']);

    $this->actingAs($user);

    expect(contenidoDescarga([$propiedad => $valor]))
        ->toContain('coincide')
        ->not->toContain('no-coincide');
})->with([
    'color' => ['filtroColorDeposicion', 'Verde'],
    'forma' => ['filtroFormaDeposicion', 'Liquida'],
    'urgencia' => ['filtroUrgencia', 4],
]);

test('sin deposiciones genera un HTML válido', function () {
    $this->actingAs(User::factory()->create());

    expect(contenidoDescarga())->toContain('<html')->toContain('</html>');
});

test('escapa la descripción en el HTML descargado', function () {
    $user = User::factory()->create();
    crearDeposicion($user, ['descripcion' => '<script>alert(1)</script>']);

    $this->actingAs($user);

    expect(contenidoDescarga())
        ->not->toContain('<script>alert(1)</script>')
        ->toContain('&lt;script&gt;alert(1)&lt;/script&gt;');
});
