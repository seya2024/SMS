<?php

namespace App\Filament\Admin\Resources\Guardians;

use App\Filament\Admin\Resources\Guardians\Pages\CreateGuardian;
use App\Filament\Admin\Resources\Guardians\Pages\EditGuardian;
use App\Filament\Admin\Resources\Guardians\Pages\ListGuardians;
use App\Filament\Admin\Resources\Guardians\Schemas\GuardianForm;
use App\Filament\Admin\Resources\Guardians\Tables\GuardiansTable;
use App\Models\Guardian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GuardianResource extends Resource
{
    protected static ?string $model = Guardian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Student Parent';

    protected static string | UnitEnum | null $navigationGroup = 'Parent Managment';

    public static function form(Schema $schema): Schema
    {
        return GuardianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuardiansTable::configure($table);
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
            'index' => ListGuardians::route('/'),
            // 'create' => CreateGuardian::route('/create'),
            // 'edit' => EditGuardian::route('/{record}/edit'),
        ];
    }
}
