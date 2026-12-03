<?php

use App\Models\User;

test('las iniciales son la primera letra de cada palabra del nombre', function (string $nombre, string $iniciales) {
    expect((new User(['name' => $nombre]))->initials())->toBe($iniciales);
})->with([
    'nombre y apellido' => ['Ana Pérez', 'AP'],
    'un solo nombre' => ['Ana', 'A'],
    'con tilde inicial' => ['Álvaro Íñiguez', 'ÁÍ'],
]);
