<?php

namespace App\Filament\Resources\Attendances\Pages;

use App\Filament\Resources\Attendances\AttendanceResource;
use App\Models\Attendance;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateAttendance extends CreateRecord
{
    protected static string $resource = AttendanceResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $firstAttendance = null;

        foreach ($data['attendance'] as $row) {
            $attendance = Attendance::create([
                'enrollment_id' => $row['enrollment_id'],
                'teacher_id' => $data['teacher_id'],
                //  'subject_id'    => $data['subject_id'],
                'date' => $data['date'],
                'status' => $row['status'],
            ]);

            if ($firstAttendance === null) {
                $firstAttendance = $attendance;
            }
        }

        return $firstAttendance;
    }
}
