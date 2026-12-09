<?php

namespace App\Filament\Widgets;

use App\Models\Vaccination;
use Filament\Widgets\ChartWidget;

class VaccinationStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Vaccination Status';

    protected static ?string $description =
        'Distribution of vaccination records by status.';

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $statuses = ['Completed', 'Pending', 'Missed'];

        $records = Vaccination::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'label' => 'Vaccinations',

                    'data' => collect($statuses)
                        ->map(fn ($status) => $records[$status] ?? 0)
                        ->all(),

                    'backgroundColor' => [
                        '#2B5240', // Completed
                        '#7FA08C', // Pending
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