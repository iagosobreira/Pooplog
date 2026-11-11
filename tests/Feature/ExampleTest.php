<?php

test('root redirects to resumen', function () {
    $response = $this->get('/');

    $response->assertRedirect('/resumen');
});
