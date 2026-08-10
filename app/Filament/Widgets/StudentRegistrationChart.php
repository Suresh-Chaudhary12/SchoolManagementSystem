<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use Filament\Widgets\ChartWidget;

class StudentRegistrationChart extends ChartWidget
{
    protected ?string $heading = 'Student Registrations';

    protected function getData(): array
    {
        $schoolId = auth()->user()->school_id;

        $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $data[] = Student::where('school_id', $schoolId)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', now()->year)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Students',
                    'data' => $data,
                ],
            ],
            'labels' => [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
