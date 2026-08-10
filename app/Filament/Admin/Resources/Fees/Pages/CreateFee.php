<?php

namespace App\Filament\Admin\Resources\Fees\Pages;

<<<<<<< HEAD:app/Filament/Admin/Resources/Fees/Pages/CreateFee.php
use App\Filament\Admin\Resources\Fees\FeeResource;
=======
use App\Filament\Resources\Fees\FeeResource;
use App\Traits\AssignSchool;
>>>>>>> 791f015bfeef9d722d71a9e717da6a93fea93519:app/Filament/Resources/Fees/Pages/CreateFee.php
use Filament\Resources\Pages\CreateRecord;

class CreateFee extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = FeeResource::class;
}
