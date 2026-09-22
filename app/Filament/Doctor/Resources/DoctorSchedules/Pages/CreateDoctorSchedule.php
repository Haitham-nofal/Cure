<?php

namespace App\Filament\Doctor\Resources\DoctorSchedules\Pages;

use App\Filament\Doctor\Resources\DoctorSchedules\DoctorScheduleResource;
use App\Services\GenerateAvailabilitiesFromSchedule;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDoctorSchedule extends CreateRecord
{
    protected static string $resource = DoctorScheduleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $doctor = Filament::auth()->user()?->doctor;

        abort_unless($doctor, 403);

        $data['doctor_id'] = $doctor->id;

        return $data;
    }

    protected function afterCreate(): void
    {
        $count = app(GenerateAvailabilitiesFromSchedule::class)
            ->handle($this->record);

        Notification::make()
            ->title('Schedule created successfully')
            ->body("{$count} availability record(s) generated.")
            ->success()
            ->send();
    }
}