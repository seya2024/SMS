<?php

namespace App\Filament\Admin\Resources\Marks\Schemas;

use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Exam;
use App\Models\Teacher;

class MarkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')->label('Student')->options(Student::all()->pluck('first_name', 'id'))->required(),
                Select::make('subject_id')->label('Subject')->options(Subject::all()->pluck('name', 'id'))->required(),
                Select::make('exam_id')->label('Exam')->options(Exam::all()->pluck('name', 'id'))->required(),
                TextInput::make('score')->label('Score')->numeric()->required(),
                TextInput::make('grade_letter')->label('Grade Letter')->maxLength(2),
                Select::make('submitted_by')->label('Submitted By')->options(Teacher::all()->pluck('first_name', 'id'))->required(),
            ]);
    }
}
