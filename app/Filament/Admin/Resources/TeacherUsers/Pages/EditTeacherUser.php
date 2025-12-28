<?php

namespace App\Filament\Admin\Resources\TeacherUsers\Pages;

use App\Filament\Admin\Resources\TeacherUsers\TeacherUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacherUser extends EditRecord
{
    protected static string $resource = TeacherUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
