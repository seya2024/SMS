<?php

namespace App\Filament\Admin\Resources\StudentUsers\Pages;

use App\Filament\Admin\Resources\StudentUsers\StudentUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentUser extends EditRecord
{
    protected static string $resource = StudentUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
