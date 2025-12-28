<?php

namespace App\Filament\Admin\Resources\StudentUsers\Pages;

use App\Filament\Admin\Resources\StudentUsers\StudentUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentUser extends CreateRecord
{
    protected static string $resource = StudentUserResource::class;
}
