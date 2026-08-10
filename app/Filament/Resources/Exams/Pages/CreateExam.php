<?php

namespace App\Filament\Resources\Exams\Pages;

use App\Filament\Resources\Exams\ExamResource;
use Filament\Resources\Pages\CreateRecord;
use App\Traits\AssignSchool;

class CreateExam extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = ExamResource::class;
}
