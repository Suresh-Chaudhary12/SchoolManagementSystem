<?php

namespace App\Filament\Admin\Resources\Enrollments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
<<<<<<< HEAD:app/Filament/Admin/Resources/Enrollments/Tables/EnrollmentsTable.php
                TextColumn::make('student_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('section_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('academic_year_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('roll_no')
=======
                TextColumn::make('examSubject.subject.subject_name')
                    ->label('Subject')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('student.user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mark_obtained')
                    ->label('Marks')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('grade')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('remarks')
                    ->sortable()
>>>>>>> 79ef815677839bfad173e796ec78faf9461ff4cd:app/Filament/Resources/Results/Tables/ResultsTable.php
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
                EditAction::make(),
                DeleteBulkAction::make(),   
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
