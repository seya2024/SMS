<?php

namespace App\Filament\Admin\Resources\StudentUsers\Schemas;

use App\Models\Student;
use App\Models\StudentUser;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Auth\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class StudentUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('User')
                    ->options(User::all()->pluck('name', 'id')) // can be Teacher or Parent
                    ->searchable()
                    ->required(),
                Select::make('student_id')
                    ->label('Student')
                    ->relationship('student', 'name') // relation name in pivot or resource model
                    ->searchable()
                    ->required()
            ]);
    }
}
