<?php

namespace App\Filament\Doctor\Resources\DoctorSchedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DoctorScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('start_date')
                    ->label('Date')
                    ->minDate(fn ($get) => $get('start_date') ?: now()->startOfDay())
                    ->required(),

                TimePicker::make('start_time')
                    ->label('From')
                    ->seconds(false)
                    ->required(),

                TimePicker::make('end_time')
                    ->label('To')
                    ->seconds(false)
                    ->after('start_time')
                    ->required(),

                Select::make('repeat_type')
                    ->label('Repeat')
                    ->options([
                        'once' => 'Once',
                        'daily' => 'Daily',
                        'weekly' => 'Weekly',
                        'monthly' => 'Monthly',
                    ])
                    ->default('once')
                    ->live()
                    ->required(),

                DatePicker::make('repeat_until')
                    ->label('Repeat Until')
                    ->minDate(fn ($get) => $get('start_date') ?: now()->startOfDay())
                    ->minDate(fn ($get) => $get('start_date'))
                    ->visible(fn ($get) => $get('repeat_type') !== 'once')
                    ->required(fn ($get) => $get('repeat_type') !== 'once'),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ])
            ->columns(2);
    }
}