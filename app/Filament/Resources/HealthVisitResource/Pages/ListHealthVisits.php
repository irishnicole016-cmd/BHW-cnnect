<?php

namespace App\Filament\Resources\HealthVisitResource\Pages;

use App\Filament\Resources\HealthVisitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHealthVisits extends ListRecords
{
    protected static string $resource = HealthVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
