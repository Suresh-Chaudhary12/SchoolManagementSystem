<?php

namespace App\Filament\Admin\Resources\Enrollments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('section_id')
                    ->required()
                    ->numeric(),
                TextInput::make('academic_year_id')
                    ->required()
                    ->numeric(),
                TextInput::make('roll_no')
                    ->required(),
                Select::make('status')
                    ->options(['active' => 'Active', 'transferred' => 'Transferred', 'completed' => 'Completed'])
                    ->default('active')
                    ->required(),
            ]);
    }
}
