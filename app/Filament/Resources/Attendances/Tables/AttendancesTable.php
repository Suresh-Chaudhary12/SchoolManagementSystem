<?php

namespace App\Filament\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
               TextColumn::make('enrollment.section.schoolClass.name')
                ->label('Class')
                ->sortable()
                ->searchable(),

            TextColumn::make('enrollment.section.name')
                ->label('Section')
                ->sortable()
                ->searchable(),

            TextColumn::make('enrollment.student.user.name')
                ->label('Student')
                ->searchable(),

            TextColumn::make('enrollment.roll_no')
                ->label('Roll No'),

            TextColumn::make('teacher.user.name')
                ->label('Teacher'),

            TextColumn::make('date')
                ->date('d M Y')
                ->sortable(),

            TextColumn::make('status')
                ->badge()
                ->colors([
                    'success' => 'present',
                    'danger' => 'absent',
                    'warning' => 'late',
                ]),
                TextColumn::make('created_at')
                    ->dateTime('d M Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('d M Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('class')
        ->relationship('enrollment.section.schoolClass', 'name'),

    SelectFilter::make('section')
        ->relationship('enrollment.section', 'name'),

    SelectFilter::make('teacher')
        ->relationship('teacher.user', 'name'),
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
