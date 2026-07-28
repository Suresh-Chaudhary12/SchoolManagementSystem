<?php

namespace App\Filament\Admin\Resources\AcadamicYears\Pages;

use App\Filament\Admin\Resources\AcadamicYears\AcadamicYearResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcadamicYears extends ListRecords
{
    protected static string $resource = AcadamicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
