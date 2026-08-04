<?php

namespace App\Filament\Resources\Enrollments\Pages;

use App\Filament\Resources\Enrollments\EnrollmentResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateEnrollment extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = EnrollmentResource::class;
}
