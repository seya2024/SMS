<?php

namespace App\Filament\Admin\Resources\Exams\Schemas;

use App\Models\AcademicYear;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;


use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput; // for text

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Exam Name')->required(),
                Select::make('term')->label('Term')->options([
                    'Term 1' => 'Term 1',
                    'Term 2' => 'Term 2',
                    'Term 3' => 'Term 3',
                ])->required(),
                Select::make('academic_year_id')->label('Academic Year')->options(AcademicYear::all()->pluck('name', 'id'))->required(),
                TextInput::make('total_mark')
                    ->label('Total Mark')
                    ->numeric()
                    ->minValue(0)
                    ->required(),

                TextInput::make('weight')
                    ->label('Weight (%)')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),
            ]);
    }
}
