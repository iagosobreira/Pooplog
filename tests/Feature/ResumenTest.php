<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get('/resumen');
    $response->assertRedirect('/login');
});

test('authenticated users can visit the resumen', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get('/resumen');
    $response->assertStatus(200);
});
