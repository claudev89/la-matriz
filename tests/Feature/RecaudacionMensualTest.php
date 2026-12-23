<?php

use App\Filament\Widgets\RecaudacionMensual;
use App\Models\Donacion;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('monthly revenue only adds up approved donations from the current month', function () {
    Storage::fake('public');
    $this->travelTo('2026-05-15 12:00:00');

    Donacion::factory()->create(['estado' => 'aprobado', 'monto' => 15000, 'created_at' => now()]);
    Donacion::factory()->create(['estado' => 'pendiente', 'monto' => 3000, 'created_at' => now()]);
    Donacion::factory()->create(['estado' => 'rechazado', 'monto' => 5000, 'created_at' => now()]);
    Donacion::factory()->create(['estado' => 'aprobado', 'monto' => 100000, 'created_at' => now()->subMonth()]);

    Livewire::test(RecaudacionMensual::class)
        ->assertSee('15.000')
        ->assertDontSee('23.000');
});
