<?php

namespace App\Filament\Doctor\Resources\Availabilities\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AvailabilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                ->minDate(fn ($get) => $get('start_date') ?: now()->startOfDay())
                    ->required(),

                TimePicker::make('start_time')
                    ->required(),

                TimePicker::make('end_time')
                    ->required(),

               
            ]);
    }
}