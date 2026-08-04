<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = StudentResource::class;
}
