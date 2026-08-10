<?php

namespace App\Filament\Resources\TeacherAttendances\Pages;

use App\Filament\Resources\TeacherAttendances\TeacherAttendanceResource;
use App\Models\TeacherAttendance;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateTeacherAttendance extends CreateRecord
{
    protected static string $resource = TeacherAttendanceResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $first = null;

        foreach ($data['attendance'] as $attendance) {

            $record = TeacherAttendance::updateOrCreate(
                [
                    'school_id'=> auth()->user()->school_id,
                    'teacher_id' => $attendance['teacher_id'],
                    'date' => $data['date'],
                ],
                [
                    'status' => $attendance['status'],
                    'check_in' => null,
                    'check_out' => null,
                    'remarks' => null,
                ]
            );

            if (! $first) {
                $first = $record;
            }
        }

        return $first;
    }



    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

}
