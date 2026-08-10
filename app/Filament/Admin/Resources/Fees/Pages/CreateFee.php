<?php

namespace App\Filament\Admin\Resources\Fees\Pages;

use App\Filament\Admin\Resources\Fees\FeeResource;
use App\Traits\AssignSchool;
use Filament\Resources\Pages\CreateRecord;

class CreateFee extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = FeeResource::class;
}
