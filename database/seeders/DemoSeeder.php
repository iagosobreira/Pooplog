<?php

namespace Database\Seeders;

use App\Models\Deposicion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Usuario de prueba con un historial realista, para ver la app con datos.
 * Email: usuario@example.com · Contraseña: password
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::firstOrCreate(
            ['email' => 'usuario@example.com'],
            [
                'name' => 'usuario',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        if (Deposicion::where('id_usuario', $usuario->id)->exists()) {
            return;
        }

        // Semilla fija: los datos salen siempre iguales.
        mt_srand(42);

        $formas = ['Ideal' => 55, 'Agrietada' => 14, 'Blanda' => 12, 'Trozos_duros' => 5, 'Grumosa' => 6, 'Pastosa' => 5, 'Liquida' => 3];
        $colores = ['Marron' => 65, 'Marron_claro' => 22, 'Amarilla' => 6, 'Verde' => 4, 'Negra' => 3];
        $urgencias = [1 => 45, 2 => 35, 3 => 14, 4 => 6];
        $notas = [
            'Después de cenar picante',
            'Con prisa antes del trabajo',
            'Tras mucho café',
            'Después del gimnasio',
            'Comida copiosa ayer',
            'Algo de molestia',
            'Tras beber poca agua',
            'Fin de semana fuera',
        ];

        $registros = [];
        $ahora = now();

        for ($dia = Carbon::create(2026, 8, 1); $dia->lte(Carbon::create(2026, 11, 13)); $dia->addDay()) {
            $veces = $this->elegir([0 => 10, 1 => 72, 2 => 18]);

            for ($i = 0; $i < $veces; $i++) {
                $hora = $i === 0 ? mt_rand(7, 9) : mt_rand(16, 22);

                $registros[] = [
                    'id_usuario' => $usuario->id,
                    'dia' => $dia->format('Y-m-d'),
                    'hora' => sprintf('%02d:%02d', $hora, mt_rand(0, 59)),
                    'nivel_urgencia' => $this->elegir($urgencias),
                    'forma' => $this->elegir($formas),
                    'color' => $this->elegir($colores),
                    'descripcion' => mt_rand(1, 100) <= 18 ? $notas[mt_rand(0, count($notas) - 1)] : null,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            }
        }

        Deposicion::insert($registros);
    }

    /**
     * Elige una clave al azar según su peso.
     *
     * @param  array<string|int, int>  $pesos
     */
    private function elegir(array $pesos): string|int
    {
        $tirada = mt_rand(1, array_sum($pesos));

        foreach ($pesos as $valor => $peso) {
            $tirada -= $peso;

            if ($tirada <= 0) {
                return $valor;
            }
        }

        return array_key_first($pesos);
    }
}
