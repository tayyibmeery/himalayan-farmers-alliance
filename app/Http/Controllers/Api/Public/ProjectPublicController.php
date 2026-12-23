<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::active()->ordered();
        if ($request->sector) $query->where('sector', $request->sector);
        if ($request->featured) $query->where('featured', filter_var($request->featured, FILTER_VALIDATE_BOOLEAN));
        $projects = $query->get();

        return response()->json([
            'success' => true,
            'data' => $projects,
            'meta' => ['sectors' => Project::getSectors()],
        ]);
    }

    public function show(string $slug)
    {
        $project = Project::active()->where('slug', $slug)->firstOrFail();

        $related = Project::active()
            ->where('id', '!=', $project->id)
            ->when($project->sector, fn($q) => $q->where('sector', $project->sector))
            ->ordered()->limit(3)->get();

        return response()->json([
            'success' => true,
            'data' => $project,
            'related' => $related,
        ]);
    }
}
