<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\SchoolClasses\SchoolClassResource;
use App\Filament\Resources\Students\StudentResource;
use App\Filament\Resources\Subjects\SubjectResource;
use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStats extends StatsOverviewWidget
{
   protected function getStats(): array
{
    $schoolId = auth()->user()->school_id;

    return [
        Stat::make('Students', Student::where('school_id', $schoolId)->count())
            ->description('Registered Students')
            ->descriptionIcon('heroicon-m-user-group')
            ->color('success')
            ->url(StudentResource::getUrl()),

        Stat::make('Teachers', Teacher::where('school_id', $schoolId)->count())
            ->description('Teaching Staff')
            ->descriptionIcon('heroicon-m-academic-cap')
            ->color('info')
            ->url(TeacherResource::getUrl()),

        Stat::make('Classes', SchoolClass::where('school_id', $schoolId)->count())
            ->description('Available Classes')
            ->descriptionIcon('heroicon-m-building-office-2')
            ->color('warning')
            ->url(SchoolClassResource::getUrl()),

        Stat::make('Subjects', Subject::where('school_id', $schoolId)->count())
            ->description('School Subjects')
            ->descriptionIcon('heroicon-m-book-open')
            ->color('primary')
            ->url(SubjectResource::getUrl()),
    ];
}
}
