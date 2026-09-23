<?php

namespace App\Filament\Doctor\Resources\Users\RelationManagers;

use App\Filament\Doctor\Resources\Users\UserResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingRelationManager extends RelationManager
{
    protected static string $relationship = 'patientBookings';

    // protected static ?string $relatedResource = UserResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $doctor = auth()->user()->doctor;

                if (! $doctor) {
                    $query->whereRaw('1 = 0');

                    return;
                }

                $query->where('doctor_id', $doctor->id);
            })
            ->columns([
                TextColumn::make('id')
                    ->label('Booking ID'),

                TextColumn::make('date')
                    ->date()
                    ->sortable(),

                TextColumn::make('time'),

                TextColumn::make('consultation_type')
                    ->label('Consultation'),

                TextColumn::make('status')
                    ->badge(),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge(),

                TextColumn::make('price')
                    ->money('USD'),
            ])
            ->defaultSort('date', 'desc');
    }
}
