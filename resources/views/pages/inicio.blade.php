<?php

use Livewire\Component;

/**
 * Página de inicio del negocio. Sirve para comprobar que Livewire
 * trabaja dentro del tenant correcto; se reemplaza por el plano del salón.
 */
new class extends Component
{
    public int $toques = 0;

    public function tocar(): void
    {
        $this->toques++;
    }
};
?>

<div class="mx-auto max-w-xl p-8">
    <h1 class="text-2xl font-semibold">{{ tenant('razon_social') }}</h1>
    <p class="text-stone-600">RUC {{ tenant('ruc') }} · rubro {{ tenant('plantilla') }}</p>

    <button wire:click="tocar" class="mt-6 rounded-lg bg-amber-700 px-5 py-3 text-white">
        Probar Livewire ({{ $toques }})
    </button>
</div>
