<?php

namespace Database\Factories;

use App\Enums\ColorDeposicion;
use App\Enums\FormaDeposicion;
use App\Models\Deposicion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deposicion>
 */
class DeposicionFactory extends Factory
{
    protected $model = Deposicion::class;

    public function definition(): array
    {
        return [
            'id_usuario' => User::factory(),
            'dia' => '2026-10-01',
            'hora' => '09:00',
            'nivel_urgencia' => 2,
            'forma' => FormaDeposicion::Ideal->value,
            'color' => ColorDeposicion::Marron->value,
            'descripcion' => null,
        ];
    }

    public function deUsuario(User $user): static
    {
        return $this->state(['id_usuario' => $user->id]);
    }
}
