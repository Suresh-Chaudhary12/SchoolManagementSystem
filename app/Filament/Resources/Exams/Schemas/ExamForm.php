<?php

namespace App\Filament\Resources\Exams\Schemas;

use App\Models\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exam_name')
                    ->label('Exam Name')
                    ->required(),
                Select::make('academic_year_id')
                    ->relationship('academicYear', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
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


                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date')
                    ->required(),
            ]);
    }
}
