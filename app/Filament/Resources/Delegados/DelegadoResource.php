<?php

namespace App\Filament\Resources\Delegados;

use App\Filament\Resources\Delegados\Pages\CreateDelegado;
use App\Filament\Resources\Delegados\Pages\EditDelegado;
use App\Filament\Resources\Delegados\Pages\ListDelegados;
use App\Filament\Resources\Delegados\Schemas\DelegadoForm;
use App\Filament\Resources\Delegados\Tables\DelegadosTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DelegadoResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'delegado';

    protected static ?string $pluralModelLabel = 'delegados';

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function getEloquentQuery() : Builder
    {
        return parent::getEloquentQuery()->role('delegado');
    }

    public static function form(Schema $schema): Schema
    {
        return DelegadoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DelegadosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDelegados::route('/'),
            'create' => CreateDelegado::route('/create'),
            'edit' => EditDelegado::route('/{record}/edit'),
        ];
    }
}
