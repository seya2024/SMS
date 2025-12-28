<?php

namespace App\Filament\Admin\Resources\Teachers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('employee_no')->label('Employee No')->required(),
                TextInput::make('first_name')->label('First Name')->required(),
                TextInput::make('last_name')->label('Last Name')->required(),
                Select::make('gender')->label('Gender')->options(['M' => 'Male', 'F' => 'Female'])->required(),
                TextInput::make('phone')->label('Phone')->required(),
                Select::make('qualification_id')
                    ->label('Qualification')
                    ->relationship('qualification', 'name')
                    ->searchable()
                    ->required(),
                DatePicker::make('hire_date')->label('Hire Date'),
                Textarea::make('remarks')->label('Remarks')->rows(3),
            ]);
    }
}
