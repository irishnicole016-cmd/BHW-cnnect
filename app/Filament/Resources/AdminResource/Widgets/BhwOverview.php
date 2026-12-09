<?php

namespace App\Filament\Widgets;

use App\Models\Household;
use App\Models\Resident;
use App\Models\HealthVisit;
use App\Models\Vaccination;
use App\Models\FollowUp;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BhwOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Households', Household::count())
                ->description('Registered households in the barangay')
                ->descriptionIcon('heroicon-m-home')
                ->color('gray'),

            Stat::make('Total Residents', Resident::count())
                ->description('Residents currently registered')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray'),

            Stat::make('Health Visits', HealthVisit::count())
                ->description('Total recorded health visits')
                ->descriptionIcon('heroicon-m-heart')
                ->color('gray'),

            Stat::make('Vaccination Records', Vaccination::count())
                ->description('Recorded vaccination entries')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('gray'),

            Stat::make(
                'Pending Follow-ups',
                FollowUp::where('status', 'Pending')->count()
            )
                ->description('Follow-ups awaiting completion')
                ->descriptionIcon('heroicon-m-clock')
                ->color('gray'),

            Stat::make(
                'Upcoming Follow-ups',
                FollowUp::where('status', 'Pending')
                    ->whereDate('follow_up_date', '>=', today())
                    ->count()
            )
                ->description('Scheduled from today onward')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('gray'),
        ];
    }

    protected function getColumns(): int
    {
        return 3;
    }
}