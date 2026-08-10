<?php

namespace App\Filament\Resources\SchoolClasses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SchoolClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Class Name')
                    ->placeholder('Grade 10')
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('teacher_id')
                    ->label('Class Teacher')
                    ->relationship('classTeacher', 'id')
                    ->getOptionLabelFromRecordUsing(fn($record) => $record->user->name)
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }
}
