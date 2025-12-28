<?php

namespace App\Filament\Admin\Resources\AcademicYears\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Year Name')->required(),
                DatePicker::make('start_date')->label('Start Date')->required(),
                DatePicker::make('end_date')->label('End Date')->required(),
                Toggle::make('is_active')->label('Active')->default(true),
            ]);
    }
}
