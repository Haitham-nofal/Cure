<?php

namespace App\Filament\Doctor\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
                DatePicker::make('birth_date'),
                TextInput::make('gender')
                    ->default(null),
                TextInput::make('country')
                    ->default(null),
                TextInput::make('language')
                    ->required()
                    ->default('en'),
                FileUpload::make('profile_image')
                    ->image(),
                TextInput::make('role')
                    ->required()
                    ->default('patient'),
            ]);
    }
}
