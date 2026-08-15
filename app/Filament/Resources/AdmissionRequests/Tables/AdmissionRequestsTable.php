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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdmissionRequestsTable
{
    /**
     * Approve one admission request
     */
    private static function approveAdmission($record): array
    {
        $plainPassword = null;

        try {
            DB::transaction(function () use ($record, &$plainPassword) {

                /*
                 * 1. Check whether email already exists
                 */
                if (User::where('email', $record->email)->exists()) {
                    throw new \Exception(
                        'A user account with this email already exists.'
                    );
                }

                /*
                 * 2. Generate temporary password
                 */
                $plainPassword = 'STD' . random_int(1000, 9999);

                /*
                 * 3. Create user account
                 */
                $user = User::create([
                    'name' => $record->name,
                    'email' => $record->email,
                    'password' => Hash::make($plainPassword),
                    'role' => 'student',
                    'school_id' => $record->school_id,
                ]);

                /*
                 * 4. Make sure user was created
                 */
                if (!$user) {
                    throw new \Exception(
                        'Failed to create user account.'
                    );
                }

                /*
                 * 5. Create student profile
                 */
                $student = Student::create([
                    'user_id' => $user->id,
                    'school_id' => $record->school_id,
                    'admission_no' => 'ADM-' . date('Y') . '-' .
                        str_pad($record->id, 4, '0', STR_PAD_LEFT),

                    'guardian_name' => $record->guardian_name,
                    'gender' => $record->gender,
                    'address' => $record->address,
                    'dob' => $record->dob,
                    'guardian_contact' => $record->guardian_contact,
                    'status' => 'active',
                ]);

                /*
                 * 6. Make sure student was created
                 */
                if (!$student) {
                    throw new \Exception(
                        'Failed to create student profile.'
                    );
                }

                /*
                 * 7. Update admission request
                 */
                $record->update([
                    'status' => 'approved',
                ]);
            });

            /*
             * 8. Send email after transaction succeeds
             */
            try {
                Mail::to($record->email)->send(
                    new AdmissionApprovedMail(
                        $record->name,
                        $record->email,
                        $plainPassword
                    )
                );
            } catch (\Throwable $mailError) {

                Log::error('Admission approval email failed', [
                    'admission_id' => $record->id,
                    'email' => $record->email,
                    'error' => $mailError->getMessage(),
                ]);

                /*
                 * Student is already created, so don't mark
                 * the whole approval as failed just because email failed.
                 */
            }

            return [
                'success' => true,
                'message' =>
                    'Admission approved successfully. ' .
                    'Student account created. ' .
                    'Temporary password: ' . $plainPassword,
            ];

        } catch (\Throwable $e) {

            Log::error('Admission Approval Failed', [
                'admission_id' => $record->id,
                'email' => $record->email,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public static function configure(Table $table): Table
    {
        return $table

            /*
             * =========================
             * TABLE COLUMNS
             * =========================
             */
            ->columns([

                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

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
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),
            ])

            /*
             * =========================
             * FILTERS
             * =========================
             */
            ->filters([

                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->label('Filter by Status'),
            ])

            /*
             * =========================
             * RECORD ACTIONS
             * =========================
             */
            ->recordActions([

                /*
                 * APPROVE
                 */
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')

                    ->visible(
                        fn ($record) =>
                            $record->status === 'pending'
                    )

                    ->requiresConfirmation()

                    ->modalHeading(
                        'Approve Admission Request'
                    )

                    ->modalDescription(
                        'Are you sure you want to approve this admission request? A student account will be created and login credentials will be sent via email.'
                    )

                    ->modalSubmitActionLabel(
                        'Yes, Approve'
                    )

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
                                ->title('Approval Failed ❌')
                                ->body(
                                    $result['message']
                                )
                                ->danger()
                                ->send();
                        }
                    }),

                /*
                 * REJECT
                 */
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')

                    ->visible(
                        fn ($record) =>
                            $record->status === 'pending'
                    )

                    ->requiresConfirmation()

                    ->modalHeading(
                        'Reject Admission Request'
                    )

                    ->modalDescription(
                        'Are you sure you want to reject this admission request?'
                    )

                    ->modalSubmitActionLabel(
                        'Yes, Reject'
                    )

                    ->form([

                        \Filament\Forms\Components\Textarea::make(
                            'remarks'
                        )
                            ->label('Reason for Rejection')
                            ->placeholder(
                                'Enter the reason for rejection...'
                            )
                            ->rows(3)
                            ->maxLength(500),
                    ])

                    ->action(function ($record, array $data) {

                        try {

                            $record->update([
                                'status' => 'rejected',
                                'remarks' =>
                                    $data['remarks']
                                    ?? 'Rejected by administrator',
                            ]);

                            Notification::make()
                                ->title(
                                    'Admission Rejected ❌'
                                )
                                ->body(
                                    'The admission request has been rejected.'
                                )
                                ->warning()
                                ->send();

                        } catch (\Throwable $e) {

                            Log::error(
                                'Admission Rejection Failed',
                                [
                                    'admission_id' =>
                                        $record->id,
                                    'error' =>
                                        $e->getMessage(),
                                ]
                            );

                            Notification::make()
                                ->title('Error ❌')
                                ->body(
                                    'Failed to reject admission: ' .
                                    $e->getMessage()
                                )
                                ->danger()
                                ->send();
                        }
                    }),

                /*
                 * EDIT
                 */
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil')
                    ->color('warning'),
            ])

            /*
             * =========================
             * BULK ACTIONS
             * =========================
             */
            ->bulkActions([

                BulkActionGroup::make([

                    /*
                     * DELETE
                     */
                    DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->icon('heroicon-o-trash')
                        ->color('danger'),

                    /*
                     * BULK APPROVE
                     *
                     * IMPORTANT:
                     * accessSelectedRecords() fixes
                     * the Filament error.
                     */
                    Action::make('bulk_approve')
                        ->label('Approve Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')

                        ->requiresConfirmation()

                        ->modalHeading(
                            'Approve Selected Requests'
                        )

                        ->modalDescription(
                            'Are you sure you want to approve all selected pending admission requests?'
                        )

                        ->modalSubmitActionLabel(
                            'Yes, Approve All'
                        )

                        /*
                         * THIS IS THE IMPORTANT FIX
                         */
                        ->accessSelectedRecords()

                        ->action(function ($livewire) {

                            $records =
                                $livewire->getSelectedTableRecords();

                            $approvedCount = 0;
                            $failedCount = 0;
                            $skippedCount = 0;

                            $errors = [];

                            foreach ($records as $record) {

                                /*
                                 * Only pending requests
                                 */
                                if ($record->status !== 'pending') {

                                    $skippedCount++;

                                    continue;
                                }

                                /*
                                 * Approve
                                 */
                                $result =
                                    self::approveAdmission(
                                        $record
                                    );

                                if ($result['success']) {

                                    $approvedCount++;

                                } else {

                                    $failedCount++;

                                    $errors[] =
                                        $record->email .
                                        ': ' .
                                        $result['message'];
                                }
                            }

                            /*
                             * Notification message
                             */
                            $message =
                                "{$approvedCount} request(s) approved successfully.";

                            if ($skippedCount > 0) {

                                $message .=
                                    " {$skippedCount} skipped (not pending).";
                            }

                            if ($failedCount > 0) {

                                $message .=
                                    " {$failedCount} failed.";
                            }

                            if (!empty($errors)) {

                                $message .=
                                    "\n\nErrors:\n" .
                                    implode(
                                        "\n",
                                        array_slice(
                                            $errors,
                                            0,
                                            5
                                        )
                                    );

                                if (count($errors) > 5) {

                                    $message .=
                                        "\n... and " .
                                        (count($errors) - 5) .
                                        " more errors.";
                                }
                            }

                            Notification::make()
                                ->title(
                                    'Bulk Approval Complete'
                                )
                                ->body($message)
                                ->success()
                                ->send();

                            /*
                             * Clear selected records
                             */
                            $livewire->deselectAllTableRecords();
                        })

                        ->deselectRecordsAfterCompletion(),
                ]),
            ])

            /*
             * =========================
             * TABLE SETTINGS
             * =========================
             */
            ->defaultSort(
                'created_at',
                'desc'
            )

            ->poll('30s')

            ->emptyStateHeading(
                'No Admission Requests'
            )

            ->emptyStateDescription(
                'All admission requests will appear here.'
            )

            ->emptyStateIcon(
                'heroicon-o-users'
            );
    }
}
