<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use App\Mail\TeacherAccountMail;
use App\Models\Teacher;
use App\Models\User;

use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CreateTeacher extends CreateRecord
{

    protected static string $resource = TeacherResource::class;

   protected function handleRecordCreation(array $data): Teacher
{
    return DB::transaction(function () use ($data) {

        $plainPassword = 'TCH' . rand(1000, 9999);

        // Create User
        $user = User::create([
            'school_id' => auth()->user()->school_id,
            'name' => $data['user']['name'],
            'email' => $data['user']['email'],
            'password' => Hash::make($plainPassword),
            'profile_photo' => $data['user']['profile_photo'] ?? null,
            'role' => 'teacher',
        ]);

        // Create Teacher
        $teacher = Teacher::create([
            'school_id' => auth()->user()->school_id,
            'user_id' => $user->id,
            'phone' => $data['phone'],
            'qualification' => $data['qualification'],
            'joining_date' => $data['joining_date'],
            'address' => $data['address'],
            'salary' => $data['salary'],
            'status' => $data['status'],
        ]);

        // Send Email
        Mail::to($user->email)->send(
            new TeacherAccountMail($user, $plainPassword)
        );
          Notification::make()
            ->success()
            ->title('Teacher Created')
            ->body('Teacher account created successfully. Login credentials sent via email.')
            ->send();

        return $teacher;
    });
}


}
