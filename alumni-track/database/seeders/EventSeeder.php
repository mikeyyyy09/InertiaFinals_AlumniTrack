<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $eventTypes = ['reunion', 'networking', 'workshop', 'seminar', 'fundraiser', 'career_fair', 'social'];
        $locations = ['Campus Hall', 'Virtual', 'Grand Hotel', 'Convention Center', 'City Library', 'Tech Hub'];

        $admin = User::where('is_admin', true)->first();

        foreach (range(1, 15) as $i) {
            $isVirtual = rand(0, 3) === 0;
            $startDate = now()->addDays(rand(-30, 90))->setHour(rand(9, 18))->setMinute(0);

            Event::create([
                'title' => 'Alumni ' . ucfirst($eventTypes[$i % count($eventTypes)]) . ' ' . rand(2024, 2025),
                'description' => 'Join us for an exciting ' . $eventTypes[$i % count($eventTypes)] . ' event. Connect with fellow alumni and expand your network.',
                'type' => $eventTypes[$i % count($eventTypes)],
                'start_date' => $startDate,
                'end_date' => $startDate->copy()->addHours(rand(2, 8)),
                'location' => $isVirtual ? 'Virtual Event' : $locations[array_rand($locations)],
                'virtual_link' => $isVirtual ? 'https://zoom.us/j/' . rand(1000000000, 9999999999) : null,
                'is_virtual' => $isVirtual,
                'max_attendees' => rand(0, 5) === 0 ? null : rand(50, 500),
                'registration_fee' => rand(0, 3) === 0 ? rand(10, 100) : 0.00,
                'is_active' => true,
                'created_by' => $admin->id,
            ]);
        }
    }
}
