<?php

namespace App\Filament\Admin\Resources\GradeSubjects;

use App\Filament\Admin\Resources\GradeSubjects\Pages\CreateGradeSubject;
use App\Filament\Admin\Resources\GradeSubjects\Pages\EditGradeSubject;
use App\Filament\Admin\Resources\GradeSubjects\Pages\ListGradeSubjects;
use App\Filament\Admin\Resources\GradeSubjects\Schemas\GradeSubjectForm;
use App\Filament\Admin\Resources\GradeSubjects\Tables\GradeSubjectsTable;
use App\Models\GradeSubject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GradeSubjectResource extends Resource
{
    protected static ?string $model = GradeSubject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Grade Subject';
    protected static string | UnitEnum | null $navigationGroup = 'Core Accademics';

    public static function form(Schema $schema): Schema
    {
        return GradeSubjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GradeSubjectsTable::configure($table);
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
            'index' => ListGradeSubjects::route('/'),
            // 'create' => CreateGradeSubject::route('/create'),
            // 'edit' => EditGradeSubject::route('/{record}/edit'),
        ];
    }
}
