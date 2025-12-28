<?php

namespace App\Filament\Admin\Resources\StudentEnrollments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Section;
use App\Models\AcademicYear;
use Filament\Forms\Components\DatePicker;
use Carbon\Carbon;


class StudentEnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label('Student')
                    ->options(Student::all()->pluck('first_name', 'id'))
                    ->required(),

                Select::make('grade_id')
                    ->label('Grade')
                    ->options(Grade::all()->pluck('name', 'id'))
                    ->required()->searchable(),

                Select::make('section_id')
                    ->label('Section')
                    ->options(Section::all()->pluck('name', 'id'))
                    ->required(),

                Select::make('academic_year_id')
                    ->label('Academic Year')
                    ->options(AcademicYear::all()->pluck('name', 'id'))
                    ->required(),

                TextInput::make('roll_no')
                    ->label('Roll Number')
                    ->numeric(),

                Select::make('promotion_status')
                    ->label('Enrollement Status')
                    ->options([
                        'New-admission' => 'New Student',
                        'Promoted' => 'Promoted',
                        'Repeating' => 'Repeating',
                        'Dropped' => 'Dropped',

                    ]),

                DatePicker::make('enrollment_date')
                    ->label('Enrollment Date')  // sets default value to current date

            ]);
    }
}
