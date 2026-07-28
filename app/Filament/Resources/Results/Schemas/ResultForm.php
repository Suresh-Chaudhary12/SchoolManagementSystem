<?php

namespace App\Filament\Resources\Results\Schemas;

use App\Models\ExamSubject;
use App\Models\Student;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ResultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('exam_subject_id')
                    ->label('Subject')
                    ->options(
                        ExamSubject::with('subject')
                            ->get()
                            ->mapWithKeys(function ($examSubject) {
                                return [
                                    $examSubject->id => $examSubject->subject?->subject_name ?? 'No Subject',
                                ];
                            })
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('student_id')
                    ->label('Student')
                    ->options(
                        Student::with('user')
                            ->get()
                            ->mapWithKeys(function ($student) {
                                return [
                                    $student->id => $student->user?->name ?? 'No User',
                                ];
                            })
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('mark_obtained')
                    ->numeric()
                    ->live()
                    ->required()
                    ->afterStateUpdated(function (Get $get, Set $set, $state) {

                        $examSubject = ExamSubject::find($get('exam_subject_id'));

                        if (! $examSubject) {
                            return;
                        }

                        $percentage = ($state / $examSubject->full_marks) * 100;

                        if ($percentage >= 90) {
                            $set('grade', 'A+');
                            $set('remarks', 'Outstanding');
                        } elseif ($percentage >= 80) {
                            $set('grade', 'A');
                            $set('remarks', 'Excellent');
                        } elseif ($percentage >= 70) {
                            $set('grade', 'B+');
                            $set('remarks', 'Very Good');
                        } elseif ($percentage >= 60) {
                            $set('grade', 'B');
                            $set('remarks', 'Good');
                        } elseif ($percentage >= 50) {
                            $set('grade', 'C+');
                            $set('remarks', 'Satisfactory');
                        } elseif ($percentage >= $examSubject->pass_marks / $examSubject->full_marks * 100) {
                            $set('grade', 'C');
                            $set('remarks', 'Pass');
                        } else {
                            $set('grade', 'F');
                            $set('remarks', 'Fail');
                        }
                    }),
                TextInput::make('grade')
                    ->readOnly()
                    ->dehydrated(),

                TextInput::make('remarks')
                    ->readOnly()
                    ->dehydrated(),
            ]);
    }
}
