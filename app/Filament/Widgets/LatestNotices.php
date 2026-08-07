<?php

namespace App\Filament\Widgets;

use App\Models\Notice;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LatestNotices extends TableWidget
{
    public function table(Table $table): Table
    {

        return $table
            ->query( Notice::query()
                    ->where('school_id', auth()->user()->school_id)
                    ->latest()
                    ->limit(5))
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->limit(40),

                TextColumn::make('created_at')
                    ->label('Published')
                    ->date(),

                TextColumn::make('createdBy.name')
                    ->label('Published By')
                    ->default('Admin'),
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
