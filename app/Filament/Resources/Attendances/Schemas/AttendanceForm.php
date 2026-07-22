<?php

namespace App\Filament\Resources\Attendances\Schemas;

use App\Models\Teacher;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('enrollment_id')
                    ->relationship('enrollment', 'roll_no')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('subject_id')
                    ->relationship('subject', 'subject_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('teacher_id')
                    ->label('Teacher')
                    ->options(
                        Teacher::all()->mapWithKeys(function ($teacher) {
                            return [$teacher->id => $teacher->user->name];
                        })
                    )
                    ->preload()
                    ->required(),
                DatePicker::make('date')
                    ->label('Attendance Date')
                    ->default(now())
                    ->required(),
                Select::make('status')
                    ->options(['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late'])
                    ->required(),
            ]);
    }
}
