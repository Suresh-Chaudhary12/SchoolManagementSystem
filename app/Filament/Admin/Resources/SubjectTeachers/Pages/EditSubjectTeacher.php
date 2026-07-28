<?php

namespace App\Filament\Admin\Resources\SubjectTeachers\Pages;

use App\Filament\Admin\Resources\SubjectTeachers\SubjectTeacherResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSubjectTeacher extends EditRecord
{
    protected static string $resource = SubjectTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
