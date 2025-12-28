<?php

namespace App\Filament\Admin\Resources\StudentUsers;

use App\Filament\Admin\Resources\StudentUsers\Pages\CreateStudentUser;
use App\Filament\Admin\Resources\StudentUsers\Pages\EditStudentUser;
use App\Filament\Admin\Resources\StudentUsers\Pages\ListStudentUsers;
use App\Filament\Admin\Resources\StudentUsers\Schemas\StudentUserForm;
use App\Filament\Admin\Resources\StudentUsers\Tables\StudentUsersTable;
use App\Models\StudentUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentUserResource extends Resource
{
    protected static ?string $model = StudentUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Student User';
    protected static string | UnitEnum | null $navigationGroup = 'User Managment';

    public static function form(Schema $schema): Schema
    {
        return StudentUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentUsersTable::configure($table);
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
            'index' => ListStudentUsers::route('/'),
            'create' => CreateStudentUser::route('/create'),
            'edit' => EditStudentUser::route('/{record}/edit'),
        ];
    }
}
