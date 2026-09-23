<?php

namespace App\Filament\Doctor\Resources\Bookings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('patient.name')
                    ->label('Patient'),
                TextEntry::make('doctor.id')
                    ->label('Doctor'),
                TextEntry::make('slot.id')
                    ->label('Slot'),
                TextEntry::make('consultation_type'),
                TextEntry::make('date')
                    ->date(),
                TextEntry::make('time')
                    ->time(),
                TextEntry::make('status'),
                TextEntry::make('price')
                    ->money(),
                TextEntry::make('payment_status'),
                TextEntry::make('cancelled_by')
                    ->placeholder('-'),
                TextEntry::make('cancel_reason')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
