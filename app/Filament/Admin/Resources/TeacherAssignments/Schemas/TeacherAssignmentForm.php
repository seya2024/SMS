<?php

namespace App\Filament\Admin\Resources\TeacherAssignments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Section;
use App\Models\AcademicYear;

class TeacherAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('teacher_id')->label('Teacher')->options(Teacher::all()->pluck('first_name', 'id'))->required(),
                Select::make('subject_id')->label('Subject')->options(Subject::all()->pluck('name', 'id'))->required(),
                Select::make('section_id')->label('Section')->options(Section::all()->pluck('name', 'id'))->required(),
                Select::make('academic_year_id')->label('Academic Year')->options(AcademicYear::all()->pluck('name', 'id'))->required(),
            ]);
    }
}
