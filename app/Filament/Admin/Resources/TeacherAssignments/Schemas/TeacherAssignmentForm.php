<?php

namespace App\Filament\Admin\Resources\TeacherAssignments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeacherAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('teacher_id')
                    ->required()
                    ->numeric(),
                TextInput::make('subject_id')
                    ->required()
                    ->numeric(),
                TextInput::make('section_id')
                    ->required()
                    ->numeric(),
                TextInput::make('academic_year_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
