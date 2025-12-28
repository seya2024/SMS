<?php

namespace App\Filament\Admin\Resources\Subjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\NumberInput;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')->label('Subject Code')->required(),
                TextInput::make('name')->label('Subject Name')->required(),
                Select::make('level')->label('Level')->options(['Primary' => 'Primary', 'Secondary' => 'Secondary'])->required(),
                //NumberInput::make('credit_hours')->label('Credit Hours')->minValue(0),

                TextInput::make('credit_hours')
                    ->label('Credit Hours')
                    ->numeric()
                    ->minValue(0),

                Select::make('is_core')->label('Core Subject')->options(['1' => 'Yes', '0' => 'No'])->required(),
            ]);
    }
}
