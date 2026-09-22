<?php

namespace App\Filament\Doctor\Resources\Availabilities\Pages;

use App\Filament\Doctor\Resources\Availabilities\AvailabilityResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateAvailability extends CreateRecord
{
    protected static string $resource = AvailabilityResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['doctor_id'] = Filament::auth()->user()?->doctor?->id;

        return $data;
    }
}