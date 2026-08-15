<?php

namespace App\Filament\Resources\Exams\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExamSubjectsRelationManager extends RelationManager
{
    protected static string $relationship = 'examSubjects';

    public function form(Schema $schema): Schema
    {
        return $schema


            ->components([
                Select::make('subject_id')
                    ->relationship('subject', 'subject_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('exam_date')
                    ->label('Exam Date')
                    ->required(),

                Select::make('teacher_id')
                    ->relationship('teacher', 'id')
                    ->getOptionLabelFromRecordUsing(fn($record) => $record->user->name)
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('full_marks')
                    ->numeric()
                    ->required(),

                TextInput::make('pass_marks')
                    ->numeric()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('subject')
            ->columns([
                TextColumn::make('subject.subject_name')
                    ->label('Subject'),

                TextColumn::make('teacher.user.name')
                    ->label('Teacher'),

                TextColumn::make('full_marks'),

                TextColumn::make('pass_marks'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
