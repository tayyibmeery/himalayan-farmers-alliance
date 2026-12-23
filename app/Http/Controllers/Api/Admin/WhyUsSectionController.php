<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyUsSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WhyUsSectionController extends Controller
{
    public function index(Request $request)
    {
        $query = WhyUsSection::query();

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%")
                ->orWhere('content', 'LIKE', "%{$request->search}%");
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = $request->per_page ?? 20;
        $sections = $query->paginate($perPage);

        return response()->json($sections);
    }

    public function store(Request $request)
    {
        // Pull all data (features may be a JSON string OR an array)
        $data = $request->all();

        // Decode features from JSON string if needed
        if (isset($data['features']) && is_string($data['features'])) {
            $decoded = json_decode($data['features'], true);
            $data['features'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : [];
        }
        if (!isset($data['features'])) {
            $data['features'] = [];
        }

        // Accept BOTH strings AND objects in features:
        //   - strings: ["Cargo express", "Secure Services"]
        //   - objects: [{"icon":"x","title":"y","description":"z"}]
        $validated = validator($data, [
            'title'    => 'required|string|max:255',
            'content'  => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'features' => 'nullable|array',
            'status'   => 'sometimes|boolean',
        ])->validate();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('whyus', 'public');
        }

        if (!isset($validated['status'])) {
            $validated['status'] = true;
        }

        $section = WhyUsSection::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Why Us section created successfully',
            'data'    => $section,
        ], 201);
    }

    public function show(WhyUsSection $whyUsSection)
    {
        return response()->json([
            'success' => true,
            'data'    => $whyUsSection,
        ]);
    }

    public function update(Request $request, WhyUsSection $whyUsSection)
    {
        $data = $request->all();

        if (isset($data['features']) && is_string($data['features'])) {
            $decoded = json_decode($data['features'], true);
            $data['features'] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : [];
        }
        if (!isset($data['features'])) {
            $data['features'] = $whyUsSection->features ?? [];
        }

        $validated = validator($data, [
            'title'    => 'sometimes|string|max:255',
            'content'  => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'features' => 'nullable|array',
            'status'   => 'sometimes|boolean',
        ])->validate();

        if ($request->hasFile('image')) {
            if ($whyUsSection->image) {
                Storage::disk('public')->delete($whyUsSection->image);
            }
            $validated['image'] = $request->file('image')->store('whyus', 'public');
        }

        $whyUsSection->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Why Us section updated successfully',
            'data'    => $whyUsSection,
        ]);
    }

    public function destroy(WhyUsSection $whyUsSection)
    {
        if ($whyUsSection->image) {
            Storage::disk('public')->delete($whyUsSection->image);
        }

        $whyUsSection->delete();

        return response()->json([
            'success' => true,
            'message' => 'Why Us section deleted successfully',
        ]);
    }
}
