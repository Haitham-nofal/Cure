<?php

namespace App\Filament\Doctor\Resources\Bookings;

use App\Filament\Doctor\Resources\Bookings\Pages\ListBookings;
use App\Filament\Doctor\Resources\Bookings\Pages\ViewBooking;
use App\Filament\Doctor\Resources\Bookings\Schemas\BookingForm;
use App\Filament\Doctor\Resources\Bookings\Schemas\BookingInfolist;
use App\Filament\Doctor\Resources\Bookings\Tables\BookingsTable;
use App\Models\Booking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('doctor_id', auth()->user()->doctor->id);
    }

    public static function form(Schema $schema): Schema
    {
        return BookingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BookingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'view' => ViewBooking::route('/{record}'),
        ];
    }
 public static function getNavigationBadge(): ?string
    {
        $doctor = auth()->user()->doctor;

        if (!$doctor) {
            return '0';
        }

      
        return static::getModel()::where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->count();
    }
}
