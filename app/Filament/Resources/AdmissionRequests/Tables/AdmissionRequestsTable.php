<?php

namespace App\Filament\Resources\AdmissionRequests\Tables;

use App\Mail\AdmissionApprovedMail;  // Changed to your existing mail class
use App\Models\Student;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdmissionRequestsTable
{
    /**
     * Private helper method to approve a single admission request
     */
     private static function approveAdmission($record): array
    {
        $plainPassword = null;

        try {
            DB::transaction(function () use ($record, &$plainPassword) {
                // Check if user already exists
                if (User::where('email', $record->email)->exists()) {
                    throw new \Exception('A user account with this email already exists.');
                }

                // Generate random password
                $plainPassword = Str::password(8);

           

                // Create User account - MAKE SURE PASSWORD IS HASHED
                $user = User::create([
                    'name' => $record->name,
                    'email' => $record->email,
                    'password' => Hash::make($plainPassword), // MUST BE HASHED
                    'role' => 'student',
                ]);

                // Verify user was created correctly
                if (!$user) {
                    throw new \Exception('Failed to create user account.');
                }

                // Create Student profile
                Student::create([
                    'user_id' => $user->id,
                    'admission_no' => 'ADM-' . date('Y') . '-' . str_pad($record->id, 4, '0', STR_PAD_LEFT),
                    'guardian_name' => $record->guardian_name,
                    'gender' => $record->gender,
                    'address' => $record->address,
                    'dob' => $record->dob,
                    'guardian_contact' => $record->guardian_contact,
                    'status' => 'active',
                ]);

                // Update admission request status
                $record->update([
                    'status' => 'approved',
                    'remarks' => 'Temporary password sent on ' . now()->format('Y-m-d H:i:s'),
                ]);
            });


                Mail::to($record->email)->send(
                    new AdmissionApprovedMail(
                        $record->name,
                        $record->email,
                        $plainPassword
                    )
                );


            return [
                'success' => true,
                'message' => 'Admission approved successfully. Student account created. Temporary password: ' . $plainPassword,
            ];

        } catch (\Exception $e) {

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('name')
                    ->label('Full Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->icon('heroicon-o-envelope'),

                TextColumn::make('gender')
                    ->badge()
                    ->colors([
                        'primary' => 'male',
                        'success' => 'female',
                        'warning' => 'other',
                    ]),

                TextColumn::make('dob')
                    ->label('Date of Birth')
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('address')
                    ->searchable()
                    ->limit(30),

                TextColumn::make('guardian_name')
                    ->label('Guardian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('guardian_contact')
                    ->label('Guardian Contact')
                    ->searchable(),

                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->icons([
                        'pending' => 'heroicon-o-clock',
                        'approved' => 'heroicon-o-check-circle',
                        'rejected' => 'heroicon-o-x-circle',
                    ])
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->label('Filter by Status'),
            ])
            ->recordActions([
                // Approve Action
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Admission Request')
                    ->modalSubheading('Are you sure you want to approve this admission request? A student account will be created and login credentials will be sent via email.')
                    ->modalButton('Yes, Approve')
                    ->action(function ($record) {
                        $result = self::approveAdmission($record);

                        if ($result['success']) {
                            Notification::make()
                                ->title('Admission Approved ✅')
                                ->body($result['message'])
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Error ❌')
                                ->body('Failed to approve admission: ' . $result['message'])
                                ->danger()
                                ->send();
                        }
                    }),

                // Reject Action
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Reject Admission Request')
                    ->modalSubheading('Are you sure you want to reject this admission request?')
                    ->modalButton('Yes, Reject')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('remarks')
                            ->label('Reason for Rejection')
                            ->placeholder('Enter the reason for rejection...')
                            ->rows(3)
                            ->maxLength(500),
                    ])
                    ->action(function ($record, array $data) {
                        try {
                            $record->update([
                                'status' => 'rejected',
                                'remarks' => $data['remarks'] ?? 'Rejected by administrator',
                            ]);

                            // Optional: Send rejection email
                            // Mail::to($record->email)->send(new AdmissionRejectedMail($record));

                            Notification::make()
                                ->title('Admission Rejected ❌')
                                ->body('The admission request has been rejected.')
                                ->warning()
                                ->send();

                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Error ❌')
                                ->body('Failed to reject admission: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                // View Action
                Action::make('view')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->modalHeading('Admission Request Details')
                    ->modalContent(function ($record) {
                        return view('filament.modals.view-admission-request', ['record' => $record]);
                    })
                    ->modalSubmitAction(false),

                // Edit Action
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil')
                    ->color('warning'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->icon('heroicon-o-trash')
                        ->color('danger'),

                    // Bulk Approve
                    Action::make('bulk_approve')
                        ->label('Approve Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Approve Selected Requests')
                        ->modalSubheading('Are you sure you want to approve all selected admission requests?')
                        ->modalButton('Yes, Approve All')
                        ->action(function ($records) {
                            $approvedCount = 0;
                            $failedCount = 0;
                            $skippedCount = 0;
                            $errors = [];

                            foreach ($records as $record) {
                                if ($record->status === 'pending') {
                                    $result = self::approveAdmission($record);

                                    if ($result['success']) {
                                        $approvedCount++;
                                    } else {
                                        $failedCount++;
                                        $errors[] = $record->email . ': ' . $result['message'];
                                    }
                                } else {
                                    $skippedCount++;
                                }
                            }

                            $message = "{$approvedCount} requests approved successfully.";
                            if ($skippedCount > 0) {
                                $message .= " {$skippedCount} skipped (not pending).";
                            }
                            if ($failedCount > 0) {
                                $message .= " {$failedCount} failed.";
                            }

                            if (!empty($errors)) {
                                $message .= "\n\nErrors:\n" . implode("\n", array_slice($errors, 0, 5));
                                if (count($errors) > 5) {
                                    $message .= "\n... and " . (count($errors) - 5) . " more errors.";
                                }
                            }

                            Notification::make()
                                ->title('Bulk Approve Complete')
                                ->body($message)
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s')
            ->emptyStateHeading('No Admission Requests')
            ->emptyStateDescription('All admission requests will appear here.')
            ->emptyStateIcon('heroicon-o-users');
    }
}
