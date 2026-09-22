<?php

use App\Providers\AppServiceProvider;
use App\Providers\PaymentServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\Filament\DoctorPanelProvider::class,
    App\Providers\PaymentServiceProvider::class,
];
