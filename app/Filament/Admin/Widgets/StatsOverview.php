<?php

namespace App\Filament\Admin\Widgets;

use App\Models\AcademicYear;
use App\Models\AdmissionRequest;
use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        $totalStudents = Student::where('status', 'active')->count();
        $totalTeachers = Teacher::where('status', 'active')->count();

        $pendingAdmissions = AdmissionRequest::where('status', 'pending')->count();

        $unpaidFees = Fee::whereIn('paid_status', ['unpaid', 'partial'])->sum('amount');

        $todayPresent = Attendance::whereDate('date', today())
            ->where('status', 'present')
            ->count();
        $todayTotal = Attendance::whereDate('date', today())->count();
        $attendanceRate = $todayTotal > 0
            ? round(($todayPresent / $todayTotal) * 100, 1) . '%'
            : 'No records';

        return [
            Stat::make('Active Academic Year', $activeYear?->name ?? 'Not set')
                ->description($activeYear
                    ? $activeYear->start_date->format('M Y') . ' - ' . $activeYear->end_date->format('M Y')
                    : 'Set one in Academic Years')
                ->color($activeYear ? 'success' : 'danger'),

            Stat::make('Total Students', $totalStudents)
                ->description('Currently active')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Total Teachers', $totalTeachers)
                ->description('Currently active')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),

            Stat::make('Today\'s Attendance', $attendanceRate)
                ->description($todayTotal > 0 ? "{$todayPresent} of {$todayTotal} marked present" : 'No attendance taken yet')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color($todayTotal > 0 && $todayPresent / max($todayTotal, 1) >= 0.75 ? 'success' : 'warning'),

            Stat::make('Pending Admission Requests', $pendingAdmissions)
                ->description('Awaiting review')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($pendingAdmissions > 0 ? 'warning' : 'success'),

            Stat::make('Outstanding Fees', 'Rs. ' . number_format($unpaidFees, 2))
                ->description('Unpaid + partially paid')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($unpaidFees > 0 ? 'danger' : 'success'),
        ];
    }
}
