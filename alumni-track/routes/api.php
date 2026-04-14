<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlumniApiController;
use App\Http\Controllers\Api\EventsApiController;

Route::prefix('v1')->group(function () {
    Route::get('/alumni', [AlumniApiController::class, 'index']);
    Route::get('/alumni/statistics', [AlumniApiController::class, 'statistics']);
    Route::get('/alumni/{alumnus}', [AlumniApiController::class, 'show']);

    Route::get('/events', [EventsApiController::class, 'index']);
    Route::get('/events/upcoming', [EventsApiController::class, 'upcoming']);
    Route::get('/events/{event}', [EventsApiController::class, 'show']);
});
