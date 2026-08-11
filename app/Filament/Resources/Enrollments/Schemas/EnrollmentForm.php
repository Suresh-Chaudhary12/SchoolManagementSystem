<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Models\SchoolClass;
use App\Models\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // Student
                Select::make('student_id')
                    ->label('Student')
                    ->relationship(
                        name: 'student',
                        modifyQueryUsing: fn ($query) => $query->with('user'),
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn ($record) =>
                            ($record->user?->name ?? 'Unknown')
                            . ' (' . ($record->admission_no ?? 'No Admission No') . ')'
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabledOn('edit'),

                // Academic Year
                Select::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabledOn('edit'),

                // Class
                Select::make('class_id')
                    ->label('Class')
                    ->options(
                        SchoolClass::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(
                        fn ($set) => $set('section_id', null)
                    )
                    ->required() ,

                // Section
                Select::make('section_id')
                    ->label('Section')
                    ->options(function (Get $get) {

                        $classId = $get('class_id');

                        if (!$classId) {
                            return [];
                        }

                        return Section::query()
                            ->where('school_class_id', $classId)
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabledOn('edit'),

                // Roll Number
                TextInput::make('roll_no')
                    ->label('Roll Number')
                    ->numeric()
                    ->required()
                    ->disabledOn('edit'),

                // Status
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'transferred' => 'Transferred',
                        'completed' => 'Completed',
                    ])
                    ->default('active')
                    ->required(),

            ]);
    }
}
