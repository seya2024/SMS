<?php

namespace App\Filament\Admin\Resources\ParentUsers\Pages;

use App\Filament\Admin\Resources\ParentUsers\ParentUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditParentUser extends EditRecord
{
    protected static string $resource = ParentUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
