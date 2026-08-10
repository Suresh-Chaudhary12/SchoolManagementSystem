<?php

namespace App\Filament\Resources\Subjects\Pages;

use App\Filament\Resources\Subjects\SubjectResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateSubject extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = SubjectResource::class;
}
