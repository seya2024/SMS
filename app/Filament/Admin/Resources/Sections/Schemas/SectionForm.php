<?php

namespace App\Filament\Resources\Sections\Schemas;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Grade;
use App\Models\AcademicYear;

class SectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Section Name')->required(),
                Select::make('grade_id')->label('Grade')->options(Grade::all()->pluck('name', 'id'))->required(),
                Select::make('academic_year_id')->label('Academic Year')->options(AcademicYear::all()->pluck('name', 'id'))->required(),
                TextInput::make('capacity')->label('Capacity')->numeric(),
            ]);
    }
}
