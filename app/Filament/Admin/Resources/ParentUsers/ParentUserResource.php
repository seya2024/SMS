<?php

namespace App\Filament\Admin\Resources\ParentUsers;

use App\Filament\Admin\Resources\ParentUsers\Pages\CreateParentUser;
use App\Filament\Admin\Resources\ParentUsers\Pages\EditParentUser;
use App\Filament\Admin\Resources\ParentUsers\Pages\ListParentUsers;
use App\Filament\Admin\Resources\ParentUsers\Schemas\ParentUserForm;
use App\Filament\Admin\Resources\ParentUsers\Tables\ParentUsersTable;
use App\Models\ParentUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ParentUserResource extends Resource
{
    protected static ?string $model = ParentUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Parenet User';
    protected static string | UnitEnum | null $navigationGroup = 'User Managment';

    //protected static ?string $navigationIcon = 'heroicon-o-user-group';
    //protected static ?string $navigationGroup = 'People Management'; // or use enum

    public static function form(Schema $schema): Schema
    {
        return ParentUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParentUsersTable::configure($table);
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
            'index' => ListParentUsers::route('/'),
            'create' => CreateParentUser::route('/create'),
            'edit' => EditParentUser::route('/{record}/edit'),
        ];
    }
}
