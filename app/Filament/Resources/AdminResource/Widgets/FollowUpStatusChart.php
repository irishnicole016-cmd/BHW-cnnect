<?php

namespace App\Filament\Widgets;

use App\Models\FollowUp;
use Filament\Widgets\ChartWidget;

class FollowUpStatusChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected static ?string $heading = 'Follow-up Status';

    protected static ?string $description =
        'Overview of resident follow-ups by status.';

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $statuses = ['Pending', 'Completed', 'Missed'];

        $records = FollowUp::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'label' => 'Follow-ups',

                    'data' => collect($statuses)
                        ->map(fn ($status) => $records[$status] ?? 0)
                        ->all(),

                    'backgroundColor' => [
                        '#7FA08C', // Pending
                        '#2B5240', // Completed
                        '#C98A7A', // Missed
                    ],

                    'borderColor' => '#F1F4F1',
                    'borderWidth' => 4,
                    'hoverOffset' => 8,
                ],
            ],

            'labels' => $statuses,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,

            'cutout' => '72%',

            'scales' => [
                'x' => [
                    'display' => false,
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'display' => false,
                    'grid' => ['display' => false],
                ],
            ],

            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',

                    'labels' => [
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'padding' => 18,
                        'color' => '#62766A',
                        'font' => [
                            'size' => 11,
                        ],
                    ],
                ],

                'tooltip' => [
                    'backgroundColor' => '#2B5240',
                    'padding' => 12,
                    'cornerRadius' => 8,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}