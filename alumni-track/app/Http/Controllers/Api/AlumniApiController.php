<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alumnus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlumniApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Alumnus::public();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->search($search);
        }

        if ($request->has('graduation_year')) {
            $query->byGraduationYear($request->input('graduation_year'));
        }

        if ($request->has('program')) {
            $query->byProgram($request->input('program'));
        }

        if ($request->has('limit')) {
            $alumni = $query->limit($request->input('limit'))->get();
        } else {
            $alumni = $query->paginate(15);
        }

        return response()->json([
            'data' => $alumni,
            'status' => 'success',
        ]);
    }

    public function show(Alumnus $alumnus): JsonResponse
    {
        if (!$alumnus->is_public) {
            return response()->json([
                'message' => 'Profile not found or is private',
                'status' => 'error',
            ], 404);
        }

        $alumnus->load(['engagements' => function ($query) {
            $query->recent()->orderBy('engagement_date', 'desc')->limit(5);
        }]);

        return response()->json([
            'data' => $alumnus,
            'status' => 'success',
        ]);
    }

    public function statistics(): JsonResponse
    {
        $stats = DB::table('alumni')
            ->select(
                DB::raw('COUNT(*) as total_alumni'),
                DB::raw('COUNT(DISTINCT graduation_year) as graduation_years'),
                DB::raw('COUNT(DISTINCT degree_program) as programs'),
                DB::raw('SUM(CASE WHEN employment_status = "employed" THEN 1 ELSE 0 END) as employed_count'),
                DB::raw('SUM(CASE WHEN is_public = true THEN 1 ELSE 0 END) as public_profiles')
            )
            ->first();

        $byYear = DB::table('alumni')
            ->select('graduation_year', DB::raw('COUNT(*) as count'))
            ->groupBy('graduation_year')
            ->orderBy('graduation_year', 'desc')
            ->limit(10)
            ->get();

        $byProgram = DB::table('alumni')
            ->select('degree_program', DB::raw('COUNT(*) as count'))
            ->groupBy('degree_program')
            ->orderBy('count', 'desc')
            ->get();

        return response()->json([
            'data' => [
                'overview' => $stats,
                'by_year' => $byYear,
                'by_program' => $byProgram,
            ],
            'status' => 'success',
        ]);
    }
}
