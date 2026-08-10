<?php

namespace App\Filament\Resources\AdmissionRequests\Pages;

use App\Filament\Resources\AdmissionRequests\AdmissionRequestResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateAdmissionRequest extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = AdmissionRequestResource::class;
}
