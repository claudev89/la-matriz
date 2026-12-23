<?php

namespace Database\Factories;

use App\Models\Donacion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

        $metodo = fake()->randomElement(['mercadopago', 'transferencia']);
        $estado = $metodo === 'mercadopago' ? 'aprobado' : fake()->randomElement(['pendiente', 'aprobado', 'rechazado']);
        $comprobante = null;

        if ($metodo === 'transferencia') {
            $comprobante = $this->generarVoucherFake($estado);
        }

        return [
            'email' => fake('es_ES')->safeEmail(),
            'nombre' => fake('es_ES')->name(),
            'rut' => $this->generarRutChileno(),
            'monto' => fake()->randomElement([3000, 5000, 10000, 15000, 20000, 25000, 50000, 100000, 150000]),
            'metodo_pago' => $metodo,
            'estado' => $estado,
            'comprobante' => $comprobante,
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

    private function generarVoucherFake(string $estado): string
    {
        $disk = Storage::disk('public');
        $ruta = 'comprobantes/voucher_'.Str::random(10).'.png';

        $img = imagecreatetruecolor(420, 260);
        $fondo = imagecolorallocate($img, 245, 247, 250);
        $borde = imagecolorallocate($img, 200, 208, 220);
        $texto = imagecolorallocate($img, 30, 41, 59);
        $acento = imagecolorallocate($img, 37, 99, 235);

        imagefill($img, 0, 0, $fondo);
        imagerectangle($img, 8, 8, 412, 252, $borde);
        imagestring($img, 5, 24, 28, 'COMPROBANTE DE TRANSFERENCIA', $acento);
        imagestring($img, 3, 24, 75, 'Banco: BancoEstado (Prueba)', $texto);
        imagestring($img, 3, 24, 105, 'Estado inicial: '.strtoupper($estado), $texto);
        imagestring($img, 3, 24, 135, 'Fecha: '.now()->format('d/m/Y H:i'), $texto);
        imagestring($img, 2, 24, 210, 'Archivo generado por DonacionFactory', $texto);

        ob_start();
        imagepng($img);
        $contenido = ob_get_clean();

        $disk->put($ruta, $contenido);

        return $ruta;
    }
}
