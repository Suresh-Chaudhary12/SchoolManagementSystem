<?php

namespace App\Filament\Admin\Resources\SchoolClasses\Pages;

use App\Filament\Admin\Resources\SchoolClasses\SchoolClassResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateSchoolClass extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = SchoolClassResource::class;
}
