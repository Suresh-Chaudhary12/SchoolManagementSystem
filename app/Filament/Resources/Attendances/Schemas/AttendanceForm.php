<?php

namespace App\Filament\Resources\Attendances\Schemas;
use Filament\Schemas\Components\Utilities\Get;
use App\Models\Section;
use App\Models\Teacher;
use App\Models\Enrollment;
use App\Models\Attendance;
use App\Models\AcademicYear;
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
                
                Select::make('academic_year_id')
                    ->label('Academic Year')
                    ->options(AcademicYear::pluck('name', 'id'))
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => $set('section_id', null))
                    ->required(),

                Select::make('section_id')
                    ->label('Class / Section')
                    ->options(function ($get) {
                        $academicYearId = $get('academic_year_id');
                        
                        if (!$academicYearId) {
                            return [];
                        }                     
                        return Section::with('schoolClass')
                            ->whereHas('enrollments', function ($query) use ($academicYearId) {
                                $query->where('academic_year_id', $academicYearId);
                            })
                            ->get()
                            ->mapWithKeys(fn ($section) => [
                                $section->id => $section->schoolClass->name . ' - ' . $section->name,
                            ]);
                    })
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if (!$state) {
                            $set('attendance', []);
                            return;
                        }

                        $academicYearId = $get('academic_year_id');

                        $students = Enrollment::with('student.user')
                            ->where('section_id', $state)
                            ->where('academic_year_id', $academicYearId)
                            ->orderBy('roll_no')
                            ->get();

                        $set('attendance', $students->map(fn ($student) => [
                            'enrollment_id' => $student->id,
                            'student' => $student->roll_no . ' - ' . $student->student->user->name,
                            'status' => 'present',
                        ])->toArray());
                    })
                    ->required(),

                Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(Teacher::with('user')->get()->pluck('user.name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
DatePicker::make('date')
    ->default(now())
    ->required()
    ->rules([
        function (Get $get) {
            return function (string $attribute, $value, \Closure $fail) use ($get) {

                $sectionId = $get('section_id');
                $academicYearId = $get('academic_year_id');

                if (! $sectionId || ! $academicYearId) {
                    return;
                }

                $exists = Attendance::whereDate('date', $value)
                    ->whereHas('enrollment', function ($query) use ($sectionId, $academicYearId) {
                        $query->where('section_id', $sectionId)
                              ->where('academic_year_id', $academicYearId);
                    })
                    ->exists();

                if ($exists) {

                    $section = Section::with('schoolClass')->find($sectionId);

                    $sectionName = $section
                        ? $section->schoolClass->name . ' - ' . $section->name
                        : 'Selected Section';

                    $fail(
                        "Attendance for {$sectionName} on {$value} has already been taken."
                    );
                }
            };
        },
    ]),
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