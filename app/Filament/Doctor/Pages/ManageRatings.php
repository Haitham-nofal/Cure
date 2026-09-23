<?php

namespace App\Filament\Doctor\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use App\Models\Rating;

class ManageRatings extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationLabel = ' patient ratings';
    protected string $view = 'filament.doctor.pages.manage-ratings';

   public function table(Table $table): Table
    {

        $doctor = \App\Models\Doctor::where('user_id', auth()->id())->first();

        return $table
            ->query(
                Rating::query()->where('doctor_id', $doctor?->id)
            )
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('patient name ')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Ratings')
                    ->formatStateUsing(fn ($state) => str_repeat('⭐', $state) . " ({$state}/5)")
                    ->sortable(),

                Tables\Columns\TextColumn::make('comment')
                    ->label('comments')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('date of rate ')
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ]);
    }
}
