<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Alumnus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query()->with('creator');

        if ($request->filled('type')) {
            $query->byType($request->input('type'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'upcoming') {
                $query->upcoming();
            } elseif ($request->input('status') === 'past') {
                $query->past();
            }
        }

        $events = $query->orderBy('start_date', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Events/Index', [
            'events' => $events,
            'filters' => $request->only(['type', 'status']),
            'eventTypes' => ['reunion', 'networking', 'workshop', 'seminar', 'fundraiser', 'career_fair', 'social'],
            'meta' => [
                'title' => 'Events',
                'description' => 'Browse upcoming and past alumni events.',
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', Event::class);

        return Inertia::render('Events/Create', [
            'meta' => [
                'title' => 'Create Event',
                'description' => 'Create a new alumni event.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Event::class);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'type' => ['required', Rule::in(['reunion', 'networking', 'workshop', 'seminar', 'fundraiser', 'career_fair', 'social'])],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
            'virtual_link' => 'nullable|url|max:255',
            'is_virtual' => 'boolean',
            'max_attendees' => 'nullable|integer|min:1',
            'registration_fee' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $event = Event::create([
            ...$validated,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load(['registrations.alumnus', 'creator']);

        $isRegistered = false;
        if (auth()->check() && auth()->user()->alumnus) {
            $isRegistered = $event->registrations->contains('alumni_id', auth()->user()->alumnus->id);
        }

        return Inertia::render('Events/Show', [
            'event' => $event,
            'isRegistered' => $isRegistered,
            'meta' => [
                'title' => $event->title,
                'description' => substr($event->description, 0, 160),
            ],
        ]);
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        return Inertia::render('Events/Edit', [
            'event' => $event,
            'meta' => [
                'title' => 'Edit Event',
                'description' => 'Update event details.',
            ],
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'type' => ['required', Rule::in(['reunion', 'networking', 'workshop', 'seminar', 'fundraiser', 'career_fair', 'social'])],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:255',
            'virtual_link' => 'nullable|url|max:255',
            'is_virtual' => 'boolean',
            'max_attendees' => 'nullable|integer|min:1',
            'registration_fee' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $event->update($validated);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }

    public function register(Event $event)
    {
        $alumnus = auth()->user()->alumnus;

        if (!$alumnus) {
            return back()->with('error', 'You must have an alumni profile to register.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'This event is full.');
        }

        if ($event->registrations()->where('alumni_id', $alumnus->id)->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }

        $event->registrations()->create([
            'alumni_id' => $alumnus->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        return back()->with('success', 'Successfully registered for the event.');
    }

    public function cancelRegistration(Event $event)
    {
        $alumnus = auth()->user()->alumnus;

        if (!$alumnus) {
            return back()->with('error', 'No alumni profile found.');
        }

        $registration = $event->registrations()->where('alumni_id', $alumnus->id)->first();

        if (!$registration) {
            return back()->with('error', 'You are not registered for this event.');
        }

        $registration->cancel();

        return back()->with('success', 'Registration cancelled successfully.');
    }
}
