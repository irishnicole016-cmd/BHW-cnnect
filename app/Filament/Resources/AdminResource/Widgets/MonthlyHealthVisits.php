<?php

namespace App\Filament\Widgets;

use App\Models\HealthVisit;
use Filament\Widgets\ChartWidget;

class MonthlyHealthVisits extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Monthly Health Visits';

    protected static ?string $description =
        'Overview of health visits recorded over the past six months.';

    protected int|string|array $columnSpan = 2;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $months = collect(range(5, 0))
            ->map(fn ($i) => now()->subMonths($i)->format('Y-m'));

        $records = HealthVisit::query()
            ->selectRaw("DATE_FORMAT(visit_date, '%Y-%m') as month")
            ->selectRaw('COUNT(*) as total')
            ->whereDate(
                'visit_date',
                '>=',
                now()->subMonths(5)->startOfMonth()
            )
            ->groupBy('month')
            ->pluck('total', 'month');

        return [
            'datasets' => [
                [
                    'label' => 'Health Visits',
                    'data' => $months->map(
                        fn ($month) => $records[$month] ?? 0
                    )->values()->all(),

                    'borderColor' => '#2B5240',
                    'backgroundColor' => 'rgba(43, 82, 64, 0.10)',

                    'borderWidth' => 3,
                    'pointBackgroundColor' => '#2B5240',
                    'pointBorderColor' => '#F1F4F1',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,

                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],

            'labels' => $months->map(
                fn ($month) => date('M Y', strtotime($month . '-01'))
            )->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,

            'plugins' => [
                'legend' => [
                    'display' => false,
                ],

                'tooltip' => [
                    'backgroundColor' => '#2B5240',
                    'titleColor' => '#FFFFFF',
                    'bodyColor' => '#FFFFFF',
                    'padding' => 12,
                    'cornerRadius' => 8,
                ],
            ],

            'interaction' => [
                'intersect' => false,
                'mode' => 'index',
            ],

            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],

                    'border' => [
                        'display' => false,
                    ],

                    'ticks' => [
                        'color' => '#62766A',
                    ],
                ],

                'y' => [
                    'beginAtZero' => true,

                    'border' => [
                        'display' => false,
                        'dash' => [4, 4],
                    ],

                    'ticks' => [
                        'precision' => 0,
                        'color' => '#62766A',
                        'padding' => 10,
                    ],

                    'grid' => [
                        'color' => 'rgba(43, 82, 64, 0.10)',
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}