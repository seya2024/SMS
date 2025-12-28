<?php

namespace App\Filament\Admin\Resources\ParentUsers\Schemas;

use App\Models\Guardian;
use App\Models\ParentUser;
use App\Models\StudentUser;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Auth\User;
use Filament\Forms\Components\Select;

class ParentUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Student')
                    ->options(User::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                Select::make('guardian_id')
                    ->label('Parent/Guardian')
                    ->options(Guardian::all()->pluck('first_name', 'id'))
                    ->searchable()
                    ->required(),
            ]);
    }
}
