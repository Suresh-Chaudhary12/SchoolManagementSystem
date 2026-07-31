<?php

namespace App\Filament\Resources\AdmissionRequests\Tables;

use App\Mail\AdmissionApprovedMail;
use App\Models\Student;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdmissionRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('gender')
                    ->badge(),
                TextColumn::make('dob')
                    ->date()
                    ->sortable(),
                TextColumn::make('address')
                    ->searchable(),
                TextColumn::make('guardian_name')
                    ->searchable(),
                TextColumn::make('guardian_contact')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        // 1. Generate random password
                        $plainPassword = Str::random(10);

                        // 2. Create User account (password auto-hashed by model cast)
                        $user = User::create([
                            'name' => $record->name,
                            'email' => $record->email,
                            'password' => $plainPassword,
                            'role' => 'student',
                        ]);

                        // 3. Create Student profile linked to that user
                        // (admission_no auto-generates itself in the model)
                        Student::create([
                            'user_id' => $user->id,
                            'gender' => $record->gender,
                            'dob' => $record->dob,
                            'address' => $record->address,
                            'guardian_name' => $record->guardian_name,
                            'guardian_contact' => $record->guardian_contact,
                            'status' => 'active',
                        ]);

                        // 4. Send email with credentials
                        Mail::to($record->email)->send(
                            new AdmissionApprovedMail($record->name, $record->email, $plainPassword)
                        );

                        // 5. Update admission request status
                        $record->update(['status' => 'approved']);

                        Notification::make()
                            ->title('Admission Approved')
                            ->body('Login credentials sent to ' . $record->email)
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'rejected']);

                        Notification::make()
                            ->title('Admission Rejected')
                            ->warning()
                            ->send();
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}