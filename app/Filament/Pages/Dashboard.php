<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    public function getHeading(): string|Htmlable
    {
        $hour = (int) now()->format('G');

        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default    => 'Good evening',
        };

        $user = Auth::user();
        $name = $user ? explode(' ', trim($user->name))[0] : '';

        return $name ? "{$greeting}, {$name}" : $greeting;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return now()->format('l, F j, Y') . ' · Barangay health overview';
    }
}