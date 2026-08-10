<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RecentStudents extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query( Student::query()
                    ->where('school_id', auth()->user()->school_id)
                    ->latest()
                    ->limit(10))

            

            ->columns([
                TextColumn::make('admission_no')
                    ->label('Admission No')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Student Name')
                    ->searchable(),

                TextColumn::make('status')
                    ->badge(),

                TextColumn::make('created_at')
                    ->label('Registered')
                    ->date(),
            ])
            ->filters([
                //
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
