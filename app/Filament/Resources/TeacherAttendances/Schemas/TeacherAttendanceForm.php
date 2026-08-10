<?php

namespace App\Filament\Resources\TeacherAttendances\Schemas;

use App\Models\Teacher;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeacherAttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            DatePicker::make('date')
                ->default(now())
                
                ->required(),

            Repeater::make('attendance')
                ->label('Teachers')
                ->default(
                    Teacher::with('user')
                        ->get()
                        ->map(fn ($teacher) => [
                            'teacher_id' => $teacher->id,
                            'teacher' => $teacher->user->name,
                            'status' => 'present',
                        ])
                        ->toArray()
                )

                ->schema([

                    Hidden::make('teacher_id'),

                    TextInput::make('teacher')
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