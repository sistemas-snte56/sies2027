<?php
namespace App\Filament\Resources\Delegados\Pages;

use App\Filament\Resources\Delegados\DelegadoResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

use App\Mail\CodigoAccesoDelegado;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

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

        // Primero se muestra el código: si el correo falla, no se pierde
        Notification::make()
            ->title('Delegado creado correctamente')
            ->body(new HtmlString("Código de acceso único: <strong>{$this->codigoAcceso}</strong>. Cópialo ahora, no se volverá a mostrar."))
            ->success()
            ->persistent()
            ->send();

        try {
            Mail::to($this->record->email)->send(
                new CodigoAccesoDelegado($this->record->name, $this->codigoAcceso)
            );
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('No se pudo enviar el correo')
                ->body('El delegado se creó, pero el correo falló. Entrega el código manualmente.')
                ->warning()
                ->persistent()
                ->send();
        }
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