<?php

namespace App\Filament\Doctor\Resources\Bookings\Tables;

use App\enum\BookingStatus;
use App\Notifications\BookingConfirmedNotification;
use App\Services\BookingService;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('patient.name')
                    ->label('Patient')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('consultation_type')
                    ->label('Consultation')
                    ->searchable(),

                TextColumn::make('date')
                    ->date()
                    ->sortable(),

                TextColumn::make('time')
                    ->time()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->searchable(),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->searchable(),

                TextColumn::make('price')
                    ->money()
                    ->sortable(),

                TextColumn::make('cancelled_by')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                //
            ])

            ->recordActions([
                ViewAction::make(),

                Action::make('accept')
                    ->label('Accept')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === BookingStatus::PENDING
                        && $record->payment_status === 'paid'
                    )
                    ->action(function ($record) {
                        $record->update([
                            'status' => BookingStatus::CONFIRMED,
                        ]);
                        $record->patient->notify(new BookingConfirmedNotification($record));
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === BookingStatus::PENDING
                    )
                    ->action(function ($record, BookingService $bookingService) {
                        $bookingService->reject($record);
                    }),
            ])

            ->toolbarActions([
                //
            ]);
    }
}
