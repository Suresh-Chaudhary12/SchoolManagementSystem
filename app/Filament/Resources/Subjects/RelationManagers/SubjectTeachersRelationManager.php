<?php

namespace App\Filament\Resources\Subjects\RelationManagers;


use App\Models\Teacher;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubjectTeachersRelationManager extends RelationManager
{
    protected static string $relationship = 'subjectTeachers';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([


                Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(
                        Teacher::with('user')
                            ->get()
                            ->mapWithKeys(fn($teacher) => [
                                $teacher->id => $teacher->user->name,
                            ])
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('teacher_id')
            ->columns([
                TextColumn::make('teacher.user.name')
                    ->label('Teacher'),


            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
