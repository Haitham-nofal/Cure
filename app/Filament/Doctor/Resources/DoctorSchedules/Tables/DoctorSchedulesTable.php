<?php

namespace App\Filament\Doctor\Resources\DoctorSchedules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DoctorSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('start_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('start_time')
                    ->label('From')
                    ->time()
                    ->sortable(),

                TextColumn::make('end_time')
                    ->label('To')
                    ->time()
                    ->sortable(),

                TextColumn::make('repeat_type')
                    ->label('Repeat')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'once' => 'Once',
                            'daily' => 'Daily',
                            'weekly' => 'Weekly',
                            'monthly' => 'Monthly',
                            default => $state,
                        }
                    ),

                TextColumn::make('repeat_until')
                    ->label('Until')
                    ->date()
                    ->placeholder('-'),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->defaultSort('start_date', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}