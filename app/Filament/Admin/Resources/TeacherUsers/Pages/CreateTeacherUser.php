<?php

namespace App\Filament\Admin\Resources\TeacherUsers\Pages;

use App\Filament\Admin\Resources\TeacherUsers\TeacherUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTeacherUser extends CreateRecord
{
    protected static string $resource = TeacherUserResource::class;
}
