<?php
/*
    namespace App\Filament\Resources\Delegados\Pages;

use App\Filament\Resources\Delegados\DelegadoResource;
use App\Mail\CodigoAccesoDelegado;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

    class CreateDelegado extends CreateRecord
    {
        protected static string $resource = DelegadoResource::class;

        protected function mutateFormDataBeforeCreate(array $data): array
        {
            // Contraseña temporal: en la parte 3.2 se reemplaza por el código de acceso
            $data['password'] = Str::random(32);

            return $data;
        }

        protected function afterCreate(): void
        {
            $this->record->assignRole('delegado');
        }    
    }
*/

namespace App\Filament\Resources\Delegados\Pages;

use App\Filament\Resources\Delegados\DelegadoResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

use App\Mail\CodigoAccesoDelegado;
use Illuminate\Support\Facades\Mail;

class CreateDelegado extends CreateRecord
{
    protected static string $resource = DelegadoResource::class;

    // 1. Memoria temporal de la petición
    protected string $codigoAcceso = '';

    // 2. Antes de guardar en la base de datos
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->codigoAcceso = $this->generarCodigoLegible();
        $data['password'] = $this->codigoAcceso;

        return $data;
    }

    // 3. Justo después de guardar en la base de datos
    protected function afterCreate(): void
    {
        $this->record->assignRole('delegado');

        // Enviamos el correo a Mailpit antes de que se pierda $this->codigoAcceso
        Mail::to($this->record->email)->send(
            new CodigoAccesoDelegado($this->record->name, $this->codigoAcceso)
        );        

        Notification::make()
            ->title('Delegado creado correctamente')
            ->body("Código de acceso único: **{$this->codigoAcceso}**. Cópialo ahora, no se volverá a mostrar.")
            ->success()
            ->persistent()
            ->send();
    }

    // 4. Generador del código de 5 caracteres (estilo K7M2X)
    private function generarCodigoLegible(): string
    {
        $caracteres = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $codigo = '';

        for ($i = 0; $i < 5; $i++) {
            $codigo .= $caracteres[random_int(0, 30)];
        }

        return $codigo;
    }
}