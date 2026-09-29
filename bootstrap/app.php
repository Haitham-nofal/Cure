<?php

use App\Console\Commands\SendBookingRemindersJob;
use App\Exceptions\SlotAlreadyBookedException;
use App\Exceptions\SlotInPastException;
use App\Exceptions\SlotNotBelongToDoctorException;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (SlotAlreadyBookedException $e, Request $request) {
            return response()->json(['message' => $e->getMessage()], 422);
        });

        $exceptions->render(function (SlotNotBelongToDoctorException $e, Request $request) {
            return response()->json(['message' => $e->getMessage()], 422);
        });

        $exceptions->render(function (SlotInPastException $e, Request $request) {
            return response()->json(['message' => $e->getMessage()], 422);
        });
        
    })->withSchedule(function (Schedule $schedule) {
    $schedule->job(new SendBookingRemindersJob())
        ->everyMinute();
})->create();
