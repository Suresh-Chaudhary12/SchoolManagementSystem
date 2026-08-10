<?php

namespace App\Filament\Widgets;

use App\Models\AdmissionRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingAdmissionRequests extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query( AdmissionRequest::query()
                    ->where('school_id', auth()->user()->school_id)
                    ->where('status', 'pending')
                    ->latest())
            ->columns([

               TextColumn::make('name')
                    ->searchable(),

               TextColumn::make('email')
                    ->searchable(),

               TextColumn::make('guardian_name')
                    ->label('Guardian'),

               TextColumn::make('guardian_contact')
                    ->label('Contact'),

               BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                    ]),

               TextColumn::make('created_at')
                    ->since(),
            ])
            ->filters([
                //
            ])
             ->actions([
                Action::make('Review')
                    ->icon('heroicon-o-eye')
                    ->url(fn (AdmissionRequest $record) =>
                        route('filament.admin.resources.admission-requests.edit', $record)
                    ),
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
