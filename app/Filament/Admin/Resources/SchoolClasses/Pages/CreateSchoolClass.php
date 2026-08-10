<?php

namespace App\Filament\Admin\Resources\SchoolClasses\Pages;

<<<<<<< HEAD:app/Filament/Admin/Resources/SchoolClasses/Pages/CreateSchoolClass.php
use App\Filament\Admin\Resources\SchoolClasses\SchoolClassResource;
=======
use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use App\Traits\AssignSchool;
>>>>>>> 791f015bfeef9d722d71a9e717da6a93fea93519:app/Filament/Resources/SchoolClasses/Pages/CreateSchoolClass.php
use Filament\Resources\Pages\CreateRecord;

class CreateSchoolClass extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = SchoolClassResource::class;
}
