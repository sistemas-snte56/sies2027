<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Ingrese con sus credenciales')] class extends Component
{
    public bool $esAdmin = false;
    public string $email = '';
    public string $password = '';
    public string $mensajeError = '';

    public function entrar(): void
    {
        $credenciales = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'El correo no es válido.',
            'password.required' => $this->esAdmin ? 'Escribe tu contraseña.' : 'Escribe tu código.',
        ]);

        // Un contador por cada combinación de correo e IP
        $llave = 'login|' . Str::lower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($llave, 5)) {
            $segundos = RateLimiter::availableIn($llave);
            $this->mostrarError("Hiciste demasiados intentos. Espera {$segundos} segundos y vuelve a intentar.");

            return;
        }

        // Si no está en modo administrador, normalizamos el código a mayúsculas y quitamos espacios
        if (! $this->esAdmin) {
            $credenciales['password'] = Str::upper(trim($credenciales['password']));
        }        

        if (! Auth::attempt($credenciales)) {
            // Suma un fallo; el contador dura 60 segundos
            RateLimiter::increment($llave, 60);
            $this->mostrarError('Los datos de acceso no son correctos. Verifica tu correo y tu código o contraseña.');

            return;
        }

        RateLimiter::clear($llave);

        $destino = Auth::user()->rutaInicio();

        if ($destino === null) {
            Auth::logout();
            $this->mostrarError('Tu cuenta todavía no tiene un acceso asignado. Comunícate con un administración.');

            return;
        }

        session()->regenerate();
        session()->forget('url.intended');

        $this->redirect($destino);
    }

    private function mostrarError(string $mensaje): void
    {
        $this->reset('password');
        $this->mensajeError = $mensaje;
        $this->dispatch('abrir-modal-error');
    }
};
?>

<div class="bg-white min-h-screen grid grid-cols-1 lg:grid-cols-[1.05fr_1fr]">

    <!-- Lado Izquierdo: Panel de Identidad (Color Guinda Institucional exacto) -->
    <section
        class="bg-gradient-to-br from-brand-2 from-0% to-brand-1 to-20% text-white p-8 lg:p-14 flex flex-col justify-between relative overflow-hidden min-h-[40vh] lg:min-h-screen">

        <!-- Círculo decorativo idéntico al original -->
        <div
            class="absolute -right-36 -bottom-36 w-[420px] h-[420px] rounded-full border-[36px] border-white/15 pointer-events-none">
        </div>

        <div class="flex flex-col gap-2 relative z-10">
            <span class="font-semibold text-sm tracking-wider opacity-90">delegados.snte.org.mx</span>
        </div>

        <div class="relative z-10 my-auto py-8">
            <h1 class="text-3xl lg:text-4xl font-extrabold text-white max-w-[520px] leading-tight mb-3">
                Registro de presuntos Delegados
            </h1>
            <p class="text-base lg:text-lg opacity-90 max-w-[480px]">
                VIII Congreso Nacional Extraordinario · 7, 8 y 9 de enero de 2027 · Expo Santa Fe México
            </p>
        </div>

        <div class="relative z-10"></div>
    </section>

    <!-- Lado Derecho: Panel de Acceso -->
    <section class="p-6 lg:p-12 flex flex-col justify-center items-center w-full max-w-[520px] mx-auto min-h-screen">

        <div class="w-full space-y-6">

            <div class="space-y-2">
                <h2 class="text-2xl font-bold text-carbon">
                    <span wire:show="!esAdmin">Entrar a mi Sección</span>
                    <span wire:show="esAdmin" wire:cloak>Entrada de administración</span>
                </h2>
                <p class="text-sm text-[#6B6560] leading-relaxed">
                    <span wire:show="!esAdmin">Escribe tu correo y el código que te entregó administración.</span>
                    <span wire:show="esAdmin" wire:cloak class="uppercase text-sm font-semibold">correo de administración.</span>
                </p>
            </div>

            <form wire:submit="entrar" class="space-y-4" novalidate>
                <div class="space-y-1">
                    <label for="email" class="block text-base font-semibold text-carbon">Correo electrónico</label>
                    <input id="email" type="email" wire:model="email" autocomplete="username"
                        class="w-full h-11 px-3 text-base rounded-lg border border-carbon/20 focus:border-naranja-500 focus:ring-1 focus:ring-naranja-500 outline-none transition">
                    <p wire:show="$errors.has('email')" wire:text="$errors.first('email')" wire:cloak
                        class="text-sm text-red-600"></p>
                </div>

                <div class="space-y-1">
                    <label for="password" class="block text-base font-semibold text-carbon">
                        <span wire:show="!esAdmin">Código</span>
                        <span wire:show="esAdmin" wire:cloak>Contraseña</span>
                    </label>

                    <input id="password"
                        x-bind:type="$wire.esAdmin ? 'password' : 'text'"
                        x-bind:maxlength="$wire.esAdmin ? null : 5"
                        x-bind:class="!$wire.esAdmin ? 'font-semibold uppercase' : ''"

                        wire:model="password"
                        autocomplete="current-password"

                        class="w-full h-11 px-3 text-lg rounded-lg border border-carbon/20 focus:border-naranja-500 focus:ring-1 focus:ring-naranja-500 outline-none transition">

                    <p wire:show="$errors.has('password')"
                    wire:text="$errors.first('password')"
                    wire:cloak
                    class="text-sm text-red-600"></p>
                </div>

                <button type="submit"
                    class="w-full h-11 rounded-lg bg-naranja-500 hover:bg-naranja-600 text-white font-semibold cursor-pointer transition">
                    Entrar
                </button>
            </form>

            <div class="pt-2 text-center">
                <button type="button"
                    x-on:click="$wire.esAdmin = ! $wire.esAdmin; $wire.password = ''; $wire.$errors.clear()"
                    class="text-xs font-medium text-[#6B6560] hover:text-carbon underline cursor-pointer">
                    <span wire:show="!esAdmin">Eres administrador</span>
                    <span wire:show="esAdmin" wire:cloak>Volver a la entrada de delegados</span>
                </button>
            </div>

        </div>

    </section>



    <flux:modal
        name="error-login"
        class="md:w-96"
        :closable="false"
        :dismissible="false"
    >
        <div class="space-y-6 text-center">

            <div class="flex justify-center">
                <div class="flex items-center justify-center w-14 h-14 rounded-full bg-red-300">
                    <flux:icon.exclamation-triangle
                        class="w-8 h-8 text-red-900"
                    />
                </div>
            </div>

            <div class="space-y-2">
                <flux:heading size="lg">
                    No fue posible iniciar sesión
                </flux:heading>

                <flux:text class="text-gray-800">
                    <span wire:text="mensajeError"></span>
                </flux:text>
            </div>

            <div class="flex justify-center">
                <flux:modal.close>
                    <flux:button variant="primary">
                        Entendido
                    </flux:button>
                </flux:modal.close>
            </div>

        </div>
    </flux:modal>

    @script
    <script>
        $wire.on('abrir-modal-error', () => {
            Flux.modal('error-login').show();
        });
    </script>
    @endscript

</div>