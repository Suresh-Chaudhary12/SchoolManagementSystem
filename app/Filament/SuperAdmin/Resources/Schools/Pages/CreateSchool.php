<?php

namespace App\Filament\SuperAdmin\Resources\Schools\Pages;

use App\Filament\SuperAdmin\Resources\Schools\SchoolResource;
use App\Mail\SchoolCreatedMail;
use App\Models\School;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Override;

class CreateSchool extends CreateRecord
{
    protected static string $resource = SchoolResource::class;
    #[Override]
    protected function handleRecordCreation(array $data): School
    {

        return DB::transaction(function () use ($data) {

            $school = School::create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'logo' => $data['logo'] ?? null,
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? true,

            ]);
            // admin user for school
            $password = 'SCH' . rand(10000, 99999);

            $admin = User::create([
                'school_id' => $school->id,
                'name'      => $school->name . ' Admin',
                'email'     => $school->email,
                'password'  => Hash::make($password),
                'role'      => 'school_admin',
            ]);
            Mail::to($admin->email)->send(
                new SchoolCreatedMail($school->name, $admin->email,  $password)
            );


            Notification::make()
                ->success()
                ->title('School Created ✅')
                ->body('School created successfully. Admin credentials sent via email.')
                ->send();

            return $school;
        });
    }
}
