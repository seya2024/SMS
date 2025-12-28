<?php

namespace App\Filament\Admin\Resources\StudentGuardians\Pages;

use App\Filament\Admin\Resources\StudentGuardians\StudentGuardianResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentGuardian extends EditRecord
{
    protected static string $resource = StudentGuardianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
