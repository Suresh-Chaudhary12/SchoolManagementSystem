<?php

namespace App\Filament\Resources\Attendances\Schemas;

use App\Models\Section;
use App\Models\Teacher;
use App\Models\Enrollment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('section_id')
                    ->label('Class / Section')
                    ->options(
                        Section::with('schoolClass')
                            ->get()
                            ->mapWithKeys(fn ($section) => [
                                $section->id => $section->schoolClass->name . ' - ' . $section->name,
                            ])
                    )
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state) {
                            $set('attendance', []);
                            return;
                        }

                        $students = Enrollment::with('student.user')
                            ->where('section_id', $state)
                            ->orderBy('roll_no')
                            ->get();

                        $set(
                            'attendance',
                            $students->map(function ($student) {
                                return [
                                    'enrollment_id' => $student->id,
                                    'student' => $student->roll_no . ' - ' . $student->student->user->name,
                                    'status' => 'present',
                                ];
                            })->toArray()
                        );
                    })
                    ->required(),

                Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(
                        Teacher::with('user')
                            ->get()
                            ->mapWithKeys(fn ($teacher) => [
                                $teacher->id => $teacher->user->name,
                            ])
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('date')
                    ->default(now())
                    ->required(),

                Repeater::make('attendance')
                    ->label('Students')
                    ->schema([
                        Hidden::make('enrollment_id'),
                        TextInput::make('student')
                            ->label('Student')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('status')
                            ->options([
                                'present' => 'Present',
                                'absent' => 'Absent',
                                'late' => 'Late',
                            ])
                            ->default('present')
                            ->required(),
                    ])
                    ->columns(2)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->default([]),
            ]);
    }
}