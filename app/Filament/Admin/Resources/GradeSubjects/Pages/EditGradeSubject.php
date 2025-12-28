<?php

namespace App\Filament\Admin\Resources\GradeSubjects\Pages;

use App\Filament\Admin\Resources\GradeSubjects\GradeSubjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGradeSubject extends EditRecord
{
    protected static string $resource = GradeSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
