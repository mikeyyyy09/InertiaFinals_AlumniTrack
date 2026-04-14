<?php

namespace App\Http\Controllers;

use App\Models\Alumnus;
use App\Models\Event;
use App\Models\Engagement;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_alumni' => Alumnus::count(),
            'public_profiles' => Alumnus::public()->count(),
            'upcoming_events' => Event::upcoming()->count(),
            'total_engagements' => Engagement::count(),
            'recent_engagements' => Engagement::recent(7)->count(),
        ];

        $recentAlumni = Alumnus::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $upcomingEvents = Event::upcoming()
            ->active()
            ->limit(5)
            ->get();

        $engagementByType = DB::table('engagements')
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentAlumni' => $recentAlumni,
            'upcomingEvents' => $upcomingEvents,
            'engagementByType' => $engagementByType,
            'meta' => [
                'title' => 'Dashboard',
                'description' => 'Alumni management dashboard with key metrics and recent activity.',
            ],
        ]);
    }
}
