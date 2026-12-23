<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%")
                    ->orWhere('excerpt', 'LIKE', "%{$request->search}%")
                    ->orWhere('location', 'LIKE', "%{$request->search}%");
            });
        }
        if ($request->sector) $query->where('sector', $request->sector);
        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }
        if ($request->featured) $query->where('featured', filter_var($request->featured, FILTER_VALIDATE_BOOLEAN));

        $sortBy = $request->sort_by ?? 'order';
        $sortOrder = $request->sort_order ?? 'asc';
        $query->orderBy($sortBy, $sortOrder);

        $projects = $query->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $projects,
            'meta' => ['sectors' => Project::getSectors()],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->prepareData($request);
        $validated = validator($data, $this->rules())->validate();

        // Cover image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        // Gallery images (multiple files)
        if ($request->hasFile('gallery_files')) {
            $paths = [];
            foreach ($request->file('gallery_files') as $f) {
                if ($f->isValid()) {
                    $paths[] = $f->store('projects', 'public');
                }
            }
            $validated['gallery'] = $paths;
        }

        if (empty($validated['slug'])) $validated['slug'] = Str::slug($validated['title']);
        if (!isset($validated['order'])) $validated['order'] = Project::count() + 1;
        if (!isset($validated['status'])) $validated['status'] = true;
        if (!isset($validated['featured'])) $validated['featured'] = false;

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully',
            'data' => $project,
        ], 201);
    }

    public function show(Project $project)
    {
        return response()->json(['success' => true, 'data' => $project]);
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->prepareData($request);
        $validated = validator($data, $this->rules($project->id))->validate();

        // Cover image
        if ($request->hasFile('image')) {
            if ($project->image) Storage::disk('public')->delete($project->image);
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        // Gallery — append new files to existing gallery
        if ($request->hasFile('gallery_files')) {
            $paths = $project->gallery ?? [];
            foreach ($request->file('gallery_files') as $f) {
                if ($f->isValid()) {
                    $paths[] = $f->store('projects', 'public');
                }
            }
            $validated['gallery'] = $paths;
        }

        if (isset($validated['title']) && empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully',
            'data' => $project,
        ]);
    }

    public function destroy(Project $project)
    {
        if ($project->image) Storage::disk('public')->delete($project->image);
        foreach ($project->gallery ?? [] as $g) {
            if (!filter_var($g, FILTER_VALIDATE_URL)) Storage::disk('public')->delete($g);
        }
        $project->delete();

        return response()->json(['success' => true, 'message' => 'Project deleted']);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|exists:projects,id',
            'items.*.order' => 'required|integer',
        ]);
        foreach ($request->items as $i) {
            Project::where('id', $i['id'])->update(['order' => $i['order']]);
        }
        return response()->json(['success' => true, 'message' => 'Reordered']);
    }

    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:projects,id',
            'status' => 'required|boolean',
        ]);
        Project::whereIn('id', $request->ids)->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|exists:projects,id']);
        $projects = Project::whereIn('id', $request->ids)->get();
        foreach ($projects as $p) {
            if ($p->image) Storage::disk('public')->delete($p->image);
            foreach ($p->gallery ?? [] as $g) {
                if (!filter_var($g, FILTER_VALIDATE_URL)) Storage::disk('public')->delete($g);
            }
        }
        Project::whereIn('id', $request->ids)->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }

    // ---------- helpers ----------

    private function prepareData(Request $request): array
    {
        $data = $request->all();
        foreach (['highlights', 'outcomes', 'gallery'] as $f) {
            if (isset($data[$f]) && is_string($data[$f])) {
                $decoded = json_decode($data[$f], true);
                $data[$f] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : [];
            }
            if (!isset($data[$f])) $data[$f] = [];
        }
        return $data;
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'title' => ($ignoreId ? 'sometimes|' : 'required|') . 'string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug' . ($ignoreId ? ',' . $ignoreId : ''),
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'sector' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'status_label' => 'nullable|string|max:50',
            'client' => 'nullable|string|max:255',
            'partners' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'budget' => 'nullable|numeric',
            'currency' => 'nullable|string|max:8',
            'highlights' => 'nullable|array',
            'highlights.*' => 'string',
            'outcomes' => 'nullable|array',
            'outcomes.*' => 'string',
            'gallery' => 'nullable|array',
            'gallery.*' => 'string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'order' => 'nullable|integer',
            'featured' => 'sometimes|boolean',
            'status' => 'sometimes|boolean',
        ];
    }
}
