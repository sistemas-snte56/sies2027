<?php

namespace App\Filament\Resources\Delegados\Pages;

use App\Filament\Resources\Delegados\DelegadoResource;
use Filament\Resources\Pages\CreateRecord;

use Illuminate\Support\Str;

class CreateDelegado extends CreateRecord
{
    protected static string $resource = DelegadoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Contraseña temporal: en la parte 3.2 se reemplaza por el código de acceso
        $data['password2026'] = Str::random(32);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->assignRole('delegado');
    }    
}
