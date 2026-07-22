<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\Teacher;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateTeacher extends CreateRecord
{
    protected static string $resource = TeacherResource::class;

    protected function handleRecordCreation(array $data): Teacher
    {
        return DB::transaction(function () use ($data) {

            // Create user
            $user = User::create([
                'name' => $data['user']['name'],
                'email' => $data['user']['email'],
                'password' => Hash::make($data['user']['password']),
                'profile_photo' => $data['user']['profile_photo'] ?? null,
                'role' => 'teacher',
            ]);

            // Create teacher
            return Teacher::create([
                'user_id' => $user->id,
                'phone' => $data['phone'],
                'qualification' => $data['qualification'],
                'joining_date' => $data['joining_date'],
                'address' => $data['address'],
                'salary' => $data['salary'],
                'status' => $data['status'],
            ]);
        });
    }
}
