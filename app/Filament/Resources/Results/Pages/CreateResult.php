<?php

namespace App\Filament\Resources\Results\Pages;

use App\Filament\Resources\Results\ResultResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateResult extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = ResultResource::class;
}
