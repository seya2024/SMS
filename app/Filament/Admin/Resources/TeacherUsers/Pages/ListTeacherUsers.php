<?php

namespace App\Filament\Admin\Resources\TeacherUsers\Pages;

use App\Filament\Admin\Resources\TeacherUsers\TeacherUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTeacherUsers extends ListRecords
{
    protected static string $resource = TeacherUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
