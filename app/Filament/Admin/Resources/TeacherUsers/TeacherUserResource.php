<?php

namespace App\Filament\Admin\Resources\TeacherUsers;

use App\Filament\Admin\Resources\TeacherUsers\Pages\CreateTeacherUser;
use App\Filament\Admin\Resources\TeacherUsers\Pages\EditTeacherUser;
use App\Filament\Admin\Resources\TeacherUsers\Pages\ListTeacherUsers;
use App\Filament\Admin\Resources\TeacherUsers\Schemas\TeacherUserForm;
use App\Filament\Admin\Resources\TeacherUsers\Tables\TeacherUsersTable;
use App\Models\TeacherUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TeacherUserResource extends Resource
{
    protected static ?string $model = TeacherUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Teacher User';
    protected static string | UnitEnum | null $navigationGroup = 'User Managment';

    public static function form(Schema $schema): Schema
    {
        return TeacherUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherUsersTable::configure($table);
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
            'index' => ListTeacherUsers::route('/'),
            'create' => CreateTeacherUser::route('/create'),
            'edit' => EditTeacherUser::route('/{record}/edit'),
        ];
    }
}
