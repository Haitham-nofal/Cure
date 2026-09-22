<?php

namespace App\Filament\Doctor\Resources\Availabilities;

use Illuminate\Database\Eloquent\Builder;
use App\Filament\Doctor\Resources\Availabilities\Pages\CreateAvailability;
use App\Filament\Doctor\Resources\Availabilities\Pages\EditAvailability;
use App\Filament\Doctor\Resources\Availabilities\Pages\ListAvailabilities;
use App\Filament\Doctor\Resources\Availabilities\Schemas\AvailabilityForm;
use App\Filament\Doctor\Resources\Availabilities\Tables\AvailabilitiesTable;
use App\Models\Availability;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AvailabilityResource extends Resource
{
    protected static ?string $model = Availability::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Clock;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';
    protected static ?string $recordTitleAttribute = 'Available Time';

    public static function form(Schema $schema): Schema
    {
        return AvailabilityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AvailabilitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $doctor = Filament::auth()->user()?->doctor;

        return parent::getEloquentQuery()
            ->when(
                $doctor,
                fn(Builder $query) => $query->where('doctor_id', $doctor->id),
                fn(Builder $query) => $query->whereRaw('1 = 0'),
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAvailabilities::route('/'),
            'create' => CreateAvailability::route('/create'),
            'edit' => EditAvailability::route('/{record}/edit'),
        ];
    }
}
