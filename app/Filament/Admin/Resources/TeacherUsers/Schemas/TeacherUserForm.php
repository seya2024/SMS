<?php

namespace App\Filament\Admin\Resources\TeacherUsers\Schemas;

use App\Models\Teacher;
use App\Models\StudentUser;
use App\Models\TeacherUser;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Auth\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class TeacherUserForm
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

                Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(Teacher::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
            ]);
    }
}
