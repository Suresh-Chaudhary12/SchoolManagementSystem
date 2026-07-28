<?php

namespace App\Filament\Admin\Widgets;

use App\Models\AdmissionRequest;
use Filament\Widgets\ChartWidget;

class AdmissionRequestsChart extends ChartWidget
{
    protected ?string $heading = 'Admission Requests by Status';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $pending = AdmissionRequest::where('status', 'pending')->count();
        $approved = AdmissionRequest::where('status', 'approved')->count();
        $rejected = AdmissionRequest::where('status', 'rejected')->count();

        return [
            'datasets' => [
                [
                    'data' => [$pending, $approved, $rejected],
                    'backgroundColor' => ['#f59e0b', '#22c55e', '#ef4444'],
                ],
            ],
            'labels' => ['Pending', 'Approved', 'Rejected'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
