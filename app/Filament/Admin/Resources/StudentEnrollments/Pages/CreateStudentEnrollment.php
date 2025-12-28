<?php

namespace App\Filament\Admin\Resources\StudentEnrollments\Pages;

use App\Filament\Admin\Resources\StudentEnrollments\StudentEnrollmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentEnrollment extends CreateRecord
{
    protected static string $resource = StudentEnrollmentResource::class;
}
