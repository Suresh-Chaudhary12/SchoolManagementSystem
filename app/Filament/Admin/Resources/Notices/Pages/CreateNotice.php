<?php

namespace App\Filament\Admin\Resources\Notices\Pages;

<<<<<<< HEAD:app/Filament/Admin/Resources/Notices/Pages/CreateNotice.php
use App\Filament\Admin\Resources\Notices\NoticeResource;
=======
use App\Filament\Resources\Notices\NoticeResource;

>>>>>>> 791f015bfeef9d722d71a9e717da6a93fea93519:app/Filament/Resources/Notices/Pages/CreateNotice.php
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

