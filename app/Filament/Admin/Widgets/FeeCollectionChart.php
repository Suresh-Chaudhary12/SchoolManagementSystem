<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Fee;
use Filament\Widgets\ChartWidget;

class FeeCollectionChart extends ChartWidget
{
    protected ?string $heading = 'Fee Collection (Last 6 Months)';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));

        $paid = [];
        $unpaid = [];
        $labels = [];

        foreach ($months as $month) {
            $labels[] = $month->format('M Y');

            $paid[] = Fee::where('paid_status', 'paid')
                ->whereYear('due_date', $month->year)
                ->whereMonth('due_date', $month->month)
                ->sum('amount');

            $unpaid[] = Fee::whereIn('paid_status', ['unpaid', 'partial'])
                ->whereYear('due_date', $month->year)
                ->whereMonth('due_date', $month->month)
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Paid',
                    'data' => $paid,
                    'backgroundColor' => '#22c55e',
                ],
                [
                    'label' => 'Unpaid / Partial',
                    'data' => $unpaid,
                    'backgroundColor' => '#ef4444',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
