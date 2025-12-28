<?php

namespace App\Filament\Admin\Resources\Guardians\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GuardianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')->label('First Name')->required(),
                TextInput::make('last_name')->label('Last Name')->required(),
                TextInput::make('phone')->label('Phone')->required(),
                TextInput::make('email')->label('Email')->email(),
                TextInput::make('occupation')->label('Occupation'),
                Textarea::make('remarks')->label('Remarks')->rows(3),
            ]);
    }
}
