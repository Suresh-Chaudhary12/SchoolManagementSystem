<?php

namespace App\Filament\Admin\Resources\Exams\Pages;

use App\Filament\Admin\Resources\Exams\ExamResource;
use Filament\Resources\Pages\CreateRecord;
use App\Traits\AssignSchool;

class CreateExam extends CreateRecord
{
    use AssignSchool;
    protected static string $resource = ExamResource::class;
}
