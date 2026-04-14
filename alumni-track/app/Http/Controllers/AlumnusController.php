<?php

namespace App\Http\Controllers;

use App\Models\Alumnus;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AlumnusController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumnus::query();

        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        if ($request->filled('graduation_year')) {
            $query->byGraduationYear($request->input('graduation_year'));
        }

        if ($request->filled('program')) {
            $query->byProgram($request->input('program'));
        }

        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->input('employment_status'));
        }

        if (!auth()->check() || !auth()->user()->is_admin) {
            $query->public();
        }

        $alumni = $query->with(['engagements', 'eventRegistrations'])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Alumni/Index', [
            'alumni' => $alumni,
            'filters' => $request->only(['search', 'graduation_year', 'program', 'employment_status']),
            'meta' => [
                'title' => 'Alumni Directory',
                'description' => 'Browse our alumni network and connect with graduates from various programs and years.',
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', Alumnus::class);

        return Inertia::render('Alumni/Create', [
            'meta' => [
                'title' => 'Add New Alumni',
                'description' => 'Create a new alumni profile in the system.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Alumnus::class);

        $validated = $request->validate([
            'student_id' => 'required|string|max:50|unique:alumni',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:alumni',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'graduation_year' => 'required|string|max:4',
            'degree_program' => 'required|string|max:100',
            'current_company' => 'nullable|string|max:150',
            'job_title' => 'nullable|string|max:100',
            'bio' => 'nullable|string',
            'linkedin_url' => 'nullable|url|max:255',
            'location' => 'nullable|string|max:150',
            'employment_status' => ['required', Rule::in(['employed', 'self_employed', 'unemployed', 'studying', 'other'])],
            'is_public' => 'boolean',
        ]);

        $alumnus = Alumnus::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('alumni.show', $alumnus)
            ->with('success', 'Alumni profile created successfully.');
    }

    public function show(Alumnus $alumnus)
    {
        if (!$alumnus->is_public && (!auth()->check() || auth()->id() !== $alumnus->user_id)) {
            abort(403, 'This profile is private.');
        }

        $alumnus->load(['engagements' => function ($query) {
            $query->recent()->orderBy('engagement_date', 'desc');
        }, 'eventRegistrations.event']);

        return Inertia::render('Alumni/Show', [
            'alumnus' => $alumnus,
            'meta' => [
                'title' => $alumnus->fullName() . ' - Alumni Profile',
                'description' => substr($alumnus->bio ?? 'Alumni profile for ' . $alumnus->fullName(), 0, 160),
            ],
        ]);
    }

    public function edit(Alumnus $alumnus)
    {
        $this->authorize('update', $alumnus);

        return Inertia::render('Alumni/Edit', [
            'alumnus' => $alumnus,
            'meta' => [
                'title' => 'Edit ' . $alumnus->fullName(),
                'description' => 'Update alumni profile information.',
            ],
        ]);
    }

    public function update(Request $request, Alumnus $alumnus)
    {
        $this->authorize('update', $alumnus);

        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:50', Rule::unique('alumni')->ignore($alumnus->id)],
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('alumni')->ignore($alumnus->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'graduation_year' => 'required|string|max:4',
            'degree_program' => 'required|string|max:100',
            'current_company' => 'nullable|string|max:150',
            'job_title' => 'nullable|string|max:100',
            'bio' => 'nullable|string',
            'linkedin_url' => 'nullable|url|max:255',
            'location' => 'nullable|string|max:150',
            'employment_status' => ['required', Rule::in(['employed', 'self_employed', 'unemployed', 'studying', 'other'])],
            'is_public' => 'boolean',
        ]);

        $alumnus->update($validated);

        return redirect()->route('alumni.show', $alumnus)
            ->with('success', 'Alumni profile updated successfully.');
    }

    public function destroy(Alumnus $alumnus)
    {
        $this->authorize('delete', $alumnus);

        $alumnus->delete();

        return redirect()->route('alumni.index')
            ->with('success', 'Alumni profile deleted successfully.');
    }
}
