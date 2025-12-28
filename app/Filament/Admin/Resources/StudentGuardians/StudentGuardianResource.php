<?php

namespace App\Filament\Admin\Resources\StudentGuardians;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\StudentGuardian;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\Guardians\Schemas\StudentGuardianForm;
use App\Filament\Admin\Resources\StudentGuardians\Pages\EditStudentGuardian;
use App\Filament\Admin\Resources\StudentGuardians\Pages\ListStudentGuardians;
use App\Filament\Admin\Resources\StudentGuardians\Pages\CreateStudentGuardian;
use App\Filament\Admin\Resources\StudentGuardians\Tables\StudentGuardiansTable;
use UnitEnum;

class StudentGuardianResource extends Resource
{
    protected static ?string $model = StudentGuardian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Student Parent';

    protected static string | UnitEnum | null $navigationGroup = 'Parent Managment';

    public static function form(Schema $schema): Schema
    {
        return StudentGuardianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentGuardiansTable::configure($table);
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
            'index' => ListStudentGuardians::route('/'),
            // 'create' => CreateStudentGuardian::route('/create'),
            // 'edit' => EditStudentGuardian::route('/{record}/edit'),
        ];
    }
}
