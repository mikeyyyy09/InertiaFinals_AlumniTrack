<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnusController;
use App\Http\Controllers\EngagementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DashboardController;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'meta' => [
            'title' => 'AlumniTrack - Connect with Your Alumni Network',
            'description' => 'AlumniTrack is a comprehensive platform for managing alumni profiles, tracking engagement, and organizing events.',
            'keywords' => 'alumni, network, university, graduates, career, networking, events',
        ],
    ]);
})->name('home');

Route::get('/about', function () {
    return Inertia::render('About', [
        'meta' => [
            'title' => 'About AlumniTrack',
            'description' => 'Learn more about our mission to connect alumni and foster professional relationships.',
        ],
    ]);
})->name('about');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('alumni', AlumnusController::class);

    Route::resource('events', EventController::class);
    Route::post('/events/{event}/register', [EventController::class, 'register'])->name('events.register');
    Route::post('/events/{event}/cancel', [EventController::class, 'cancelRegistration'])->name('events.cancel');

    Route::middleware(['admin'])->group(function () {
        Route::resource('engagements', EngagementController::class);
    });
});

require __DIR__.'/auth.php';
