<?php

namespace App\Filament\Admin\Resources\ClassSubjectGenerates\Pages;

use App\Filament\Admin\Resources\ClassSubjectGenerates\ClassSubjectGenerateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditClassSubjectGenerate extends EditRecord
{
    protected static string $resource = ClassSubjectGenerateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
