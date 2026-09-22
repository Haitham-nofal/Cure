<?php

namespace App\Filament\Doctor\Pages;

use App\Models\Doctor;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class DoctorInformation extends Page
{


 protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Information';

    protected static ?string $title = 'Doctor Information';

    protected string $view = 'filament.doctor.pages.doctor-information';







    public ?array $data = [];

 

    public function mount(): void
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        $this->form->fill([
            // User
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'birth_date' => $user->birth_date,
            'gender' => $user->gender,
            'country' => $user->country,
            'profile_image' => $user->profile_image,

            // Doctor
            'specialist_id' => $doctor->specialist_id,
            'about' => $doctor->about,
            'experience' => $doctor->experience,
            'education' => $doctor->education,
            'languages' => $doctor->languages,
            'consultation_price' => $doctor->consultation_price,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(20),

                        DatePicker::make('birth_date'),

                        Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                            ]),

                        TextInput::make('country')
                            ->maxLength(100),

                        FileUpload::make('profile_image')
                            ->image()
                            ->directory('doctors/profile-images')
                            ->disk('public'),
                    ])
                    ->columns(2),

                Section::make('Professional Information')
                    ->schema([
                        Select::make('specialist_id')
                            ->label('Specialist')
                            ->options(
                                \App\Models\Specialist::query()
                                    ->pluck('name', 'id')
                                    ->toArray()
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('experience')
                            ->maxLength(255),

                        Textarea::make('about')
                            ->rows(5)
                            ->columnSpanFull(),

                        Textarea::make('education')
                            ->rows(5)
                            ->columnSpanFull(),

                        TextInput::make('languages')
                            ->maxLength(255),

                        TextInput::make('consultation_price')
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        /** @var User $user */
        $user = Auth::user();

        /** @var Doctor $doctor */
        $doctor = $user->doctor;

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'gender' => $data['gender'] ?? null,
            'country' => $data['country'] ?? null,
            'profile_image' => $data['profile_image'] ?? null,
        ]);

        $doctor->update([
            'specialist_id' => $data['specialist_id'],
            'about' => $data['about'] ?? null,
            'experience' => $data['experience'] ?? null,
            'education' => $data['education'] ?? null,
            'languages' => $data['languages'] ?? null,
            'consultation_price' => $data['consultation_price'] ?? null,
        ]);

        Notification::make()
            ->title('Information updated successfully')
            ->success()
            ->send();
    }
}
