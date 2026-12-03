<?php

use App\Enums\ColorDeposicion;

test('cada color tiene su etiqueta', function (ColorDeposicion $color, string $etiqueta) {
    expect($color->label())->toBe($etiqueta);
})->with([
    [ColorDeposicion::Amarilla, 'Amarilla'],
    [ColorDeposicion::Negra, 'Negra'],
    [ColorDeposicion::Verde, 'Verde'],
    [ColorDeposicion::Arcilla, 'Arcilla'],
    [ColorDeposicion::Roja, 'Roja'],
    [ColorDeposicion::Marron, 'Marrón'],
    [ColorDeposicion::Marron_claro, 'Marrón claro'],
]);

test('cada color tiene un hex válido y distinto', function () {
    $hex = array_map(fn (ColorDeposicion $color) => $color->hex(), ColorDeposicion::cases());

    foreach ($hex as $valor) {
        expect($valor)->toMatch('/^#[0-9a-f]{6}$/i');
    }

    expect(array_unique($hex))->toHaveCount(count(ColorDeposicion::cases()));
});
