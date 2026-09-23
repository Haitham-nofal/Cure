<?php

namespace App\Filament\Doctor\Resources\DoctorSchedules;

use App\Filament\Doctor\Resources\DoctorSchedules\Pages\CreateDoctorSchedule;
use App\Filament\Doctor\Resources\DoctorSchedules\Pages\EditDoctorSchedule;
use App\Filament\Doctor\Resources\DoctorSchedules\Pages\ListDoctorSchedules;
use App\Filament\Doctor\Resources\DoctorSchedules\Schemas\DoctorScheduleForm;
use App\Filament\Doctor\Resources\DoctorSchedules\Tables\DoctorSchedulesTable;
use App\Models\DoctorSchedule;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class DoctorScheduleResource extends Resource
{
    protected static ?string $model = DoctorSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Time Slots';

    protected static ?string $modelLabel = 'Time Slot';

    protected static ?string $pluralModelLabel = 'Time Slots';

    public static function getEloquentQuery(): Builder
    {
        $doctorId = Filament::auth()->user()?->doctor?->id;

        return parent::getEloquentQuery()
            ->where('doctor_id', $doctorId);
    }

    public static function form(Schema $schema): Schema
    {
        return DoctorScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DoctorSchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDoctorSchedules::route('/'),
            'create' => CreateDoctorSchedule::route('/create'),
            'edit' => EditDoctorSchedule::route('/{record}/edit'),
        ];
    }
}