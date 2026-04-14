<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventsApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Event::active();

        if ($request->has('type')) {
            $query->byType($request->input('type'));
        }

        if ($request->has('status')) {
            if ($request->input('status') === 'upcoming') {
                $query->upcoming();
            } elseif ($request->input('status') === 'past') {
                $query->past();
            }
        }

        $events = $query->orderBy('start_date', 'desc')->paginate(15);

        return response()->json([
            'data' => $events,
            'status' => 'success',
        ]);
    }

    public function show(Event $event): JsonResponse
    {
        if (!$event->is_active) {
            return response()->json([
                'message' => 'Event not found',
                'status' => 'error',
            ], 404);
        }

        $event->load(['registrations.alumnus']);
        $event->attendee_count = $event->attendees()->count();

        return response()->json([
            'data' => $event,
            'status' => 'success',
        ]);
    }

    public function upcoming(): JsonResponse
    {
        $events = Event::upcoming()
            ->active()
            ->limit(5)
            ->get();

        return response()->json([
            'data' => $events,
            'status' => 'success',
        ]);
    }
}
