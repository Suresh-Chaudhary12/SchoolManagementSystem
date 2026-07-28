<?php

namespace App\Filament\Admin\Resources\TeacherAssignments\Pages;

use App\Filament\Admin\Resources\TeacherAssignments\TeacherAssignmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacherAssignment extends EditRecord
{
    protected static string $resource = TeacherAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
