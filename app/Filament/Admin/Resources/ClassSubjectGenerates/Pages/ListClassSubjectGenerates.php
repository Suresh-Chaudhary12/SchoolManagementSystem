<?php

namespace App\Filament\Admin\Resources\ClassSubjectGenerates\Pages;

use App\Filament\Admin\Resources\ClassSubjectGenerates\ClassSubjectGenerateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassSubjectGenerates extends ListRecords
{
    protected static string $resource = ClassSubjectGenerateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
