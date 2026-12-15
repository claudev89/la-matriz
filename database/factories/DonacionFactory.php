<?php

namespace Database\Factories;

use App\Models\Donacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donacion>
 */
class DonacionFactory extends Factory
{
    protected $model = Donacion::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fecha = match (fake()->numberBetween(1, 5)) {
            1 => now(),
            2 => fake()->dateTimeBetween('-6 days', '-1 day'),
            3 => fake()->dateTimeBetween('-1 month', '-7 days'),
            4 => fake()->dateTimeBetween('-6 months', '-1 month'),
            5 => fake()->dateTimeBetween('-1 year', '-6 months'),
        };

        return [
            'email' => fake('es_ES')->safeEmail(),
            'nombre' => fake('es_ES')->name(),
            'rut' => $this->generarRutChileno(),
            'monto' => fake()->randomElement([3000, 5000, 10000, 15000, 20000, 25000, 50000, 100000, 150000]),
            'mensual' => fake()->boolean(30),
            'created_at' => $fecha,
            'updated_at' => $fecha,
        ];
    }

    private function generarRutChileno(): string
    {
        $numero = fake()->numberBetween(7000000, 25999999);
        $suma = 0;
        $multiplo = 2;

        foreach (array_reverse(str_split((string) $numero)) as $digito) {
            $suma += (int) $digito * $multiplo;
            $multiplo = $multiplo < 7 ? $multiplo + 1 : 2;
        }

        $resto = 11 - ($suma % 11);
        $dv = match ($resto) {
            11 => '0',
            10 => 'K',
            default => (string) $resto,
        };

        return "{$numero}-{$dv}";
    }
}
