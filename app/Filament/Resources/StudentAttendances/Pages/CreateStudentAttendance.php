<?php

namespace App\Filament\Resources\StudentAttendances\Pages;

use App\Filament\Resources\StudentAttendances\StudentAttendanceResource;
use App\Models\StudentAttendance;

use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateStudentAttendance extends CreateRecord
{
    protected static string $resource = StudentAttendanceResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $firstRecord = null;

        foreach ($data['attendance'] as $attendance) {

            $record = StudentAttendance::updateOrCreate(
                [
                    'school_id'=> auth()->user()->school_id,
                    'enrollment_id' => $attendance['enrollment_id'],
                    'date' => $data['date'],
                ],
                [
                    'teacher_id' => $data['teacher_id'],
                    'status' => $attendance['status'],
                    'remarks' => null,
                ]
            );

            if (! $firstRecord) {
                $firstRecord = $record;
            }
        }

        return $firstRecord;
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Attendance saved successfully.')
            ->success();
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

}
