<?php

namespace App\Filament\Admin\Resources\Students\Schemas;

use App\Models\Grade;
use App\Models\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_no')->unique()
                    ->label('Student No')
                    ->required()
                    ->maxLength(255),

                TextInput::make('first_name')
                    ->label('First Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('middle_name')
                    ->label('Middle Name')
                    ->maxLength(255),

                TextInput::make('last_name')
                    ->label('Last Name')
                    ->required()
                    ->maxLength(255),

                Select::make('gender')
                    ->label('Gender')
                    ->options([
                        'M' => 'Male',
                        'F' => 'Female',
                    ])
                    ->required(),

                DatePicker::make('date_of_birth')
                    ->label('Date of Birth')
                    ->required(),

                DatePicker::make('admission_date')
                    ->label('Admission Date')
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'Active' => 'Active',
                        'Graduated' => 'Graduated',
                        'Dropped' => 'Dropped',
                        'Suspended' => 'Suspended',
                    ])
                    ->required(),

                Textarea::make('remarks')
                    ->label('Remarks')
                    ->rows(3),
            ]);
    }
}
