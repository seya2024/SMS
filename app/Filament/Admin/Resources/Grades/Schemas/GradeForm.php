<?php

namespace App\Filament\Resources\Grades\Schemas;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\NumberInput;
use Filament\Schemas\Schema;

class GradeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Grade Name')->required(),
                Select::make('level')->label('Level')->options(['Primary' => 'Primary', 'Secondary' => 'Secondary'])->required(),
                TextInput::make('order_no')
                    ->label('Order No')
                    ->numeric()
                    ->required(),


            ]);
    }
}
