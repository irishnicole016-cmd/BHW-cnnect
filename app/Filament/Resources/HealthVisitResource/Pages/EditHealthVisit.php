<?php

namespace App\Filament\Resources\HealthVisitResource\Pages;

use App\Filament\Resources\HealthVisitResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHealthVisit extends EditRecord
{
    protected static string $resource = HealthVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
