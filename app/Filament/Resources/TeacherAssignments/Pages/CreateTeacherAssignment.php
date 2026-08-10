<?php

namespace App\Filament\Resources\TeacherAssignments\Pages;

use App\Filament\Resources\TeacherAssignments\TeacherAssignmentResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateTeacherAssignment extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = TeacherAssignmentResource::class;
}
