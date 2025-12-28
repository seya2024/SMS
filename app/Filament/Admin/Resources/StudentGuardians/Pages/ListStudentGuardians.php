<?php

namespace App\Filament\Admin\Resources\StudentGuardians\Pages;

use App\Filament\Admin\Resources\StudentGuardians\StudentGuardianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentGuardians extends ListRecords
{
    protected static string $resource = StudentGuardianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
