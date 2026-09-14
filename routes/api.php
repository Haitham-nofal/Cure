<?php

use App\Http\Controllers\Api\SearchApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

 


Route::get('/search', SearchApiController::class);




// php artisan install:api
// composer require laravel/scout