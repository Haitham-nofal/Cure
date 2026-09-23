<?php

namespace App\Filament\Doctor\Resources\Bookings\Pages;

use App\Filament\Doctor\Resources\Bookings\BookingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;
}
