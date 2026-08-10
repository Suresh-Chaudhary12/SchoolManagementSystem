<?php

namespace App\Filament\Widgets;

use App\Models\Fee;
use Filament\Widgets\ChartWidget;

class FeeCollectionChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Fee Collection';

    protected function getData(): array
    {
        $schoolId = auth()->user()->school_id;

        $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $data[] = Fee::where('school_id', $schoolId)
                ->where('paid_status', 'paid')
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', now()->year)
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Collected Fees',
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
        return 'line';
    }
}
