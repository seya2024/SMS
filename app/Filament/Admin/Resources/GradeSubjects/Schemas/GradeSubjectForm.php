<?php

namespace App\Filament\Admin\Resources\GradeSubjects\Schemas;

use App\Models\Grade;
use App\Models\Subject;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class GradeSubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('grade_id')
                    ->label('Grade')
                    ->options(Grade::all()->pluck('name', 'id')) // fetch all grades
                    ->searchable()
                    ->required(),

                Select::make('subject_id')
                    ->label('Subject')
                    ->options(Subject::all()->pluck('name', 'id')) // fetch all subjects
                    ->searchable()
                    ->required(),
            ]);
    }
}
