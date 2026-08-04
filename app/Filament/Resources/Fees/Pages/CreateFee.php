<?php

namespace App\Filament\Resources\Fees\Pages;

use App\Filament\Resources\Fees\FeeResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateFee extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = FeeResource::class;
}
