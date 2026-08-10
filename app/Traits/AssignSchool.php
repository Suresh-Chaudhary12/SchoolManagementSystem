<?php

namespace App\Traits;

trait AssignSchool
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['school_id'] = auth()->user()->school_id;

        return $data;
    }
}
