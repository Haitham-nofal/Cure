<?php

namespace App\Filament\Doctor\Resources\Availabilities\Pages;

use App\Filament\Doctor\Resources\Availabilities\AvailabilityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAvailabilities extends ListRecords
{
    protected static string $resource = AvailabilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
