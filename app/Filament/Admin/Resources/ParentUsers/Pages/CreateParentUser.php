<?php

namespace App\Filament\Admin\Resources\ParentUsers\Pages;

use App\Filament\Admin\Resources\ParentUsers\ParentUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateParentUser extends CreateRecord
{
    protected static string $resource = ParentUserResource::class;
}
