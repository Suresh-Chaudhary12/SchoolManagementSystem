<?php

namespace App\Filament\Resources\TeacherAttendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeacherAttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
               TextColumn::make('teacher.user.name')
    ->label('Teacher')
    ->searchable()
    ->sortable(),
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
               
            TextColumn::make('status')
    ->badge()
    ->colors([
        'success' => 'present',
        'danger' => 'absent',
        'warning' => 'late',
        'info' => 'leave',
    ]),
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
