<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Models\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required()
                    ->searchable()
                    ->preload(),


                Select::make('section_id')
                    ->label('Class / Section')
                    ->options(
                        Section::with('schoolClass')
                            ->get()
                            ->mapWithKeys(fn($section) => [
                                $section->id => $section->schoolClass->name . ' - ' . $section->name,
                            ])
                    )
                    ->searchable()
                    ->required(),

                TextInput::make('roll_no')
                    ->required()
                    ->numeric(),

                Select::make('academic_year_id')
                    ->relationship('academicYear', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('status')
                    ->options(['active' => 'Active', 'transferred' => 'Transferred', 'completed' => 'Completed'])
                    ->default('active')
                    ->required(),
            ]);
    }
}
