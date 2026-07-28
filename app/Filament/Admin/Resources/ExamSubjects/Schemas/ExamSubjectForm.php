<?php

namespace App\Filament\Admin\Resources\ExamSubjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExamSubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exam_id')
                    ->required()
                    ->numeric(),
                TextInput::make('subject_id')
                    ->required()
                    ->numeric(),
                TextInput::make('teacher_id')
                    ->required()
                    ->numeric(),
                TextInput::make('full_marks')
                    ->required()
                    ->numeric(),
                TextInput::make('pass_marks')
                    ->required()
                    ->numeric(),
            ]);
    }
}
