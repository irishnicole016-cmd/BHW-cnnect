<?php

namespace App\Filament\Widgets;

use App\Models\Household;
use Filament\Widgets\ChartWidget;

class ResidentsPerHouseholdChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Residents per Household';

    protected static ?string $description =
        'Top 10 households ranked by registered residents.';

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $households = Household::query()
            ->withCount('residents')
            ->orderByDesc('residents_count')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Residents',

                    'data' => $households
                        ->pluck('residents_count')
                        ->all(),

                    'backgroundColor' => '#7FA08C',
                    'hoverBackgroundColor' => '#2B5240',
                    'borderRadius' => 8,
                    'barThickness' => 18,
                ],
            ],

            'labels' => $households
                ->pluck('household_number')
                ->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',

            'responsive' => true,
            'maintainAspectRatio' => false,

            'plugins' => [
                'legend' => [
                    'display' => false,
                ],

                'tooltip' => [
                    'backgroundColor' => '#2B5240',
                    'padding' => 12,
                    'cornerRadius' => 8,
                ],
            ],

            'scales' => [
                'x' => [
                    'beginAtZero' => true,

                    'ticks' => [
                        'precision' => 0,
                        'color' => '#62766A',
                    ],

                    'grid' => [
                        'color' => 'rgba(43, 82, 64, 0.10)',
                    ],
                ],

                'y' => [
                    'ticks' => [
                        'color' => '#2F4238',
                    ],

                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}