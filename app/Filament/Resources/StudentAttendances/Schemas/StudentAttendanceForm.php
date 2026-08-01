<?php

namespace App\Filament\Resources\StudentAttendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\AcademicYear;
use App\Models\Section;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;

class StudentAttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                  Select::make('academic_year_id')
                ->label('Academic Year')
              ->options(AcademicYear::pluck('name', 'id')->toArray())
                ->live()
                ->required(),

            Select::make('section_id')
                ->label('Class / Section')
                ->options(function (callable $get) {

                    if (!$get('academic_year_id')) {
                        return [];
                    }

                    return Section::with('schoolClass')
                        ->whereHas('enrollments', function ($query) use ($get) {
                            $query->where('academic_year_id', $get('academic_year_id'));
                        })
                        ->get()
                        ->mapWithKeys(fn($section) => [
                            $section->id => $section->schoolClass->name . ' - ' . $section->name,
                        ]);

                })
                ->live()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {

                    if (!$state) {
                        $set('attendance', []);
                        return;
                    }

                    $students = Enrollment::with('student.user')
                        ->where('section_id', $state)
                        ->where('academic_year_id', $get('academic_year_id'))
                        ->orderBy('roll_no')
                        ->get();

                    $set(
                        'attendance',
                        $students->map(fn($student) => [
                            'enrollment_id' => $student->id,
                            'student' => $student->roll_no . ' - ' . $student->student->user->name,
                            'status' => 'present',
                            'remarks' => '',
                        ])->toArray()
                    );

                })
                ->required(),

            Select::make('teacher_id')
                ->label('Teacher')
                ->options(
                    Teacher::with('user')
                        ->get()
                        ->mapWithKeys(fn($teacher) => [
                            $teacher->id => $teacher->user?->name,
                        ])->toArray()
                )
                ->searchable()
                ->required(),

            DatePicker::make('date')
                ->default(now())
                ->required(),

          Repeater::make('attendance')
    ->schema([
        Hidden::make('enrollment_id'),

        TextInput::make('student')
            ->disabled()
            ->dehydrated(false),

        Select::make('status')
            ->options([
                'present' => 'Present',
                'absent' => 'Absent',
                'late' => 'Late',
                'leave' => 'Leave',
            ])
            ->default('present')
            ->native(false)
            ->required(),
    ])
    ->columns(2)
    ->addable(false)
    ->deletable(false)
    ->reorderable(false),
            ]);
    }
}
