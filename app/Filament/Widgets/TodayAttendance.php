<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\StudentAttendances\StudentAttendanceResource;
use App\Models\StudentAttendance;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TodayAttendance extends StatsOverviewWidget
{

    protected function getStats(): array
    {
        $schoolId = auth()->user()->school_id;

        $present = StudentAttendance::where('school_id', $schoolId)
            ->whereDate('date', today())
            ->where('status', 'present')
            ->count();

        $absent = StudentAttendance::where('school_id', $schoolId)
            ->whereDate('date', today())
            ->where('status', 'absent')
            ->count();

        $leave = StudentAttendance::where('school_id', $schoolId)
            ->whereDate('date', today())
            ->where('status', 'leave')
            ->count();

        return [
            Stat::make('Present Today', $present)
                ->description('Students Present')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->url(StudentAttendanceResource::getUrl()),

            Stat::make('Absent Today', $absent)
                ->description('Students Absent')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger')
                ->url(StudentAttendanceResource::getUrl()),

            Stat::make('On Leave', $leave)
                ->description('Students on Leave')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(StudentAttendanceResource::getUrl()),
        ];
    }
   
}
