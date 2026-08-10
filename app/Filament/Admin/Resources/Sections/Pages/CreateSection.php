<?php

namespace App\Filament\Admin\Resources\Sections\Pages;

use App\Filament\Admin\Resources\Sections\SectionResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateSection extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = SectionResource::class;
}
