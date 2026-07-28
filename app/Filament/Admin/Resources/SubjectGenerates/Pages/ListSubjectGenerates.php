<?php

namespace App\Filament\Admin\Resources\SubjectGenerates\Pages;

use App\Filament\Admin\Resources\SubjectGenerates\SubjectGenerateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubjectGenerates extends ListRecords
{
    protected static string $resource = SubjectGenerateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
