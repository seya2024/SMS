<?php

namespace App\Filament\Admin\Resources\ParentUsers\Pages;

use App\Filament\Admin\Resources\ParentUsers\ParentUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParentUsers extends ListRecords
{
    protected static string $resource = ParentUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
