<?php

namespace App\Filament\Resources\TeacherAssignments\Schemas;

use App\Models\Section;
use App\Models\Teacher;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TeacherAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(
                        Teacher::with('user')
                            ->get()
                            ->mapWithKeys(function ($teacher) {
                                return [
                                    $teacher->id => $teacher->user->name
                                ];
                            })
                    )
                    ->searchable()
                    ->required(),
                Select::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'subject_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('section_id')
                    ->label('Class / Section')
                    ->options(
                    Section::with('schoolClass')
                            ->get()
                            ->mapWithKeys(function ($section) {
                                return [
                                    $section->id => $section->schoolClass->name . ' - ' . $section->name
                                ];
                            })
                    )
                    ->searchable()
                    ->required(),

                Select::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name')
                    ->required(),
            ]);
    }
}
