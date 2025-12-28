<?php

namespace App\Filament\Admin\Resources\StudentUsers\Pages;

use App\Filament\Admin\Resources\StudentUsers\StudentUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentUsers extends ListRecords
{
    protected static string $resource = StudentUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
