<?php

namespace App\Filament\Admin\Resources\Enrollments\Pages;

<<<<<<< HEAD:app/Filament/Admin/Resources/Enrollments/Pages/CreateEnrollment.php
use App\Filament\Admin\Resources\Enrollments\EnrollmentResource;
=======
use App\Filament\Resources\Enrollments\EnrollmentResource;
use App\Traits\AssignSchool;
>>>>>>> 791f015bfeef9d722d71a9e717da6a93fea93519:app/Filament/Resources/Enrollments/Pages/CreateEnrollment.php
use Filament\Resources\Pages\CreateRecord;

class CreateEnrollment extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = EnrollmentResource::class;
}
