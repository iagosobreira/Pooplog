<?php

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;

test('cada forma tiene su etiqueta y su imagen de la escala de Bristol', function (FormaDeposicion $forma, string $etiqueta, string $imagen) {
    expect($forma->label())->toBe($etiqueta)
        ->and($forma->text_images())->toBe($imagen);
})->with([
    [FormaDeposicion::Trozos_duros, 'Trozos duros', 'tipo1'],
    [FormaDeposicion::Grumosa, 'Alargada y grumosa', 'tipo2'],
    [FormaDeposicion::Agrietada, 'Alargada con grietas', 'tipo3'],
    [FormaDeposicion::Ideal, 'Alargada y lisa', 'tipo4'],
    [FormaDeposicion::Blanda, 'Trozos blandos', 'tipo5'],
    [FormaDeposicion::Pastosa, 'Pastosa', 'tipo6'],
    [FormaDeposicion::Liquida, 'Acuosa', 'tipo7'],
]);

test('existe la imagen de cada forma, por defecto y para cada color', function () {
    $carpetas = ['default', ...array_map(fn (ColorDeposicion $color) => $color->value, ColorDeposicion::cases())];

    foreach ($carpetas as $carpeta) {
        foreach (FormaDeposicion::cases() as $forma) {
            $ruta = __DIR__."/../../public/img/forma-bristol/{$carpeta}/{$forma->text_images()}.png";

            expect(file_exists($ruta))->toBeTrue("Falta la imagen {$carpeta}/{$forma->text_images()}.png");
        }
    }
});
