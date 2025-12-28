<?php

namespace App\Filament\Resources\Guardians\Schemas;

use Filament\Forms;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\ParentUser;
use App\Models\StudentUser;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class StudentGuardianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label('Student')
                    ->options(fn() => Student::all()->pluck('first_name', 'id'))
                    ->searchable()
                    ->required(),

                Select::make('guardian_id')
                    ->label('Parent')
                    ->options(fn() => Guardian::all()->pluck('first_name', 'id'))
                    ->searchable()
                    ->required(),

                Select::make('relationship')
                    ->label('Relationship')
                    ->options([
                        'Father' => 'Father',
                        'Mother' => 'Mother',
                        'Uncle' => 'Uncle',
                        'Aunt' => 'Aunt',
                        'Other' => 'Other',
                    ])
                    ->nullable(),
            ]);
    }
}
