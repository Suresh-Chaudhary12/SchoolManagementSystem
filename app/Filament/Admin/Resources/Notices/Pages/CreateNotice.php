<?php

namespace App\Filament\Admin\Resources\Notices\Pages;

use App\Filament\Admin\Resources\Notices\NoticeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateNotice extends CreateRecord
{

    protected static string $resource = NoticeResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['school_id'] = Auth::user()->school_id;
    $data['posted_by'] = Auth::id();
    $data['posted_date'] = now();

    return $data;
}

}

