<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Portal del Coordinador')] class extends Component
{
    //
};
?>

<div class="min-h-screen bg-crema p-6">
    <h1 class="text-2xl font-bold text-carbon">Portal del Coordinador</h1>
    <p class="text-carbon">Hola, {{ auth()->user()->name }}.</p>

    <div class="mt-4">
        <x-cerrar-sesion />
    </div>
</div>