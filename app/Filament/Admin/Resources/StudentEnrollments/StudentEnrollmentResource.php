<?php

namespace App\Filament\Admin\Resources\StudentEnrollments;

use App\Filament\Admin\Resources\StudentEnrollments\Pages\CreateStudentEnrollment;
use App\Filament\Admin\Resources\StudentEnrollments\Pages\EditStudentEnrollment;
use App\Filament\Admin\Resources\StudentEnrollments\Pages\ListStudentEnrollments;
use App\Filament\Admin\Resources\StudentEnrollments\Schemas\StudentEnrollmentForm;
use App\Filament\Admin\Resources\StudentEnrollments\Tables\StudentEnrollmentsTable;
use App\Models\StudentEnrollment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentEnrollmentResource extends Resource
{
    protected static ?string $model = StudentEnrollment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Student Enrollement';
    protected static string | UnitEnum | null $navigationGroup = 'Core Accademics';

    public static function form(Schema $schema): Schema
    {
        return StudentEnrollmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentEnrollmentsTable::configure($table);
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
            'index' => ListStudentEnrollments::route('/'),
            // 'create' => CreateStudentEnrollment::route('/create'),
            // 'edit' => EditStudentEnrollment::route('/{record}/edit'),
        ];
    }
}
