<?php

namespace App\Filament\Admin\Resources\SubjectGenerates\Pages;

use App\Filament\Admin\Resources\SubjectGenerates\SubjectGenerateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSubjectGenerate extends EditRecord
{
    protected static string $resource = SubjectGenerateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
