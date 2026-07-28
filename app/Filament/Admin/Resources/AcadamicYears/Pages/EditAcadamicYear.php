<?php

namespace App\Filament\Admin\Resources\AcadamicYears\Pages;

use App\Filament\Admin\Resources\AcadamicYears\AcadamicYearResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAcadamicYear extends EditRecord
{
    protected static string $resource = AcadamicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
