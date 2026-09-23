<?php

namespace App\Filament\Doctor\Resources\Users\Pages;

use App\Filament\Doctor\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
