<?php

namespace App\Filament\Resources\StudentAttendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;

class StudentAttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('enrollment.roll_no')
                    ->label('Roll No')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('enrollment.student.user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('enrollment.section.schoolClass.name')
                    ->label('Class')
                    ->sortable(),

                TextColumn::make('enrollment.section.name')
                    ->label('Section')
                    ->sortable(),

                TextColumn::make('teacher.user.name')
                    ->label('Teacher')
                    ->sortable(),

                TextColumn::make('date')
                    ->date()
                    ->sortable(),

                BadgeColumn::make('status')
                    ->colors([
                        'success' => 'present',
                        'danger' => 'absent',
                        'warning' => 'late',
                        'gray' => 'leave',
                    ]),
            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'present' => 'Present',
                        'absent' => 'Absent',
                        'late' => 'Late',
                        'leave' => 'Leave',
                    ]),

                
                

            ])

            ->defaultSort('date', 'desc')

            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}