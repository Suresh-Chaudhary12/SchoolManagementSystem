<?php

namespace App\Filament\Admin\Resources\Students\Pages;

<<<<<<< HEAD:app/Filament/Admin/Resources/Students/Pages/CreateStudent.php
use App\Filament\Admin\Resources\Students\StudentResource;
=======
use App\Filament\Resources\Students\StudentResource;
use App\Traits\AssignSchool;
>>>>>>> 791f015bfeef9d722d71a9e717da6a93fea93519:app/Filament/Resources/Students/Pages/CreateStudent.php
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = StudentResource::class;
}
