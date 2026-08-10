<?php

namespace App\Filament\Admin\Resources\Sections\Pages;

<<<<<<< HEAD:app/Filament/Admin/Resources/Sections/Pages/CreateSection.php
use App\Filament\Admin\Resources\Sections\SectionResource;
=======
use App\Filament\Resources\Sections\SectionResource;
use App\Traits\AssignSchool;
>>>>>>> 791f015bfeef9d722d71a9e717da6a93fea93519:app/Filament/Resources/Sections/Pages/CreateSection.php
use Filament\Resources\Pages\CreateRecord;

class CreateSection extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = SectionResource::class;
}
