<?php

namespace App\Http\Controllers;

use App\Models\Engagement;
use App\Models\Alumnus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class EngagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Engagement::query()->with('alumnus');

        if ($request->has('type')) {
            $query->byType($request->input('type'));
        }

        if ($request->has('alumni_id')) {
            $query->where('alumni_id', $request->input('alumni_id'));
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->byDateRange($request->input('start_date'), $request->input('end_date'));
        }

        $engagements = $query->orderBy('engagement_date', 'desc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Engagements/Index', [
            'engagements' => $engagements,
            'filters' => $request->only(['type', 'alumni_id', 'start_date', 'end_date']),
            'engagementTypes' => ['event_attendance', 'donation', 'mentorship', 'survey_response', 'newsletter_open', 'job_referral', 'networking'],
            'meta' => [
                'title' => 'Engagement Tracking',
                'description' => 'Track and manage alumni engagement activities.',
            ],
        ]);
    }

    public function create(Request $request)
    {
        $this->authorize('create', Engagement::class);

        $alumni = Alumnus::public()->orderBy('last_name')->get();

        return Inertia::render('Engagements/Create', [
            'alumni' => $alumni,
            'preselectedAlumniId' => $request->input('alumni_id'),
            'meta' => [
                'title' => 'Record Engagement',
                'description' => 'Log a new engagement activity.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Engagement::class);

        $validated = $request->validate([
            'alumni_id' => 'required|exists:alumni,id',
            'type' => ['required', Rule::in(['event_attendance', 'donation', 'mentorship', 'survey_response', 'newsletter_open', 'job_referral', 'networking'])],
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'engagement_date' => 'required|date',
            'value' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:50',
            'metadata' => 'nullable|array',
        ]);

        $engagement = Engagement::create($validated);

        return redirect()->route('engagements.show', $engagement)
            ->with('success', 'Engagement recorded successfully.');
    }

    public function show(Engagement $engagement)
    {
        $engagement->load('alumnus');

        return Inertia::render('Engagements/Show', [
            'engagement' => $engagement,
            'meta' => [
                'title' => $engagement->title,
                'description' => 'Engagement details for ' . $engagement->alumnus->fullName(),
            ],
        ]);
    }

    public function edit(Engagement $engagement)
    {
        $this->authorize('update', $engagement);

        $alumni = Alumnus::public()->orderBy('last_name')->get();

        return Inertia::render('Engagements/Edit', [
            'engagement' => $engagement,
            'alumni' => $alumni,
            'meta' => [
                'title' => 'Edit Engagement',
                'description' => 'Update engagement record.',
            ],
        ]);
    }

    public function update(Request $request, Engagement $engagement)
    {
        $this->authorize('update', $engagement);

        $validated = $request->validate([
            'alumni_id' => 'required|exists:alumni,id',
            'type' => ['required', Rule::in(['event_attendance', 'donation', 'mentorship', 'survey_response', 'newsletter_open', 'job_referral', 'networking'])],
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'engagement_date' => 'required|date',
            'value' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:50',
            'metadata' => 'nullable|array',
        ]);

        $engagement->update($validated);

        return redirect()->route('engagements.show', $engagement)
            ->with('success', 'Engagement updated successfully.');
    }

    public function destroy(Engagement $engagement)
    {
        $this->authorize('delete', $engagement);

        $engagement->delete();

        return redirect()->route('engagements.index')
            ->with('success', 'Engagement deleted successfully.');
    }
}
