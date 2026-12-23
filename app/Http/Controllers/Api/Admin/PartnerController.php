<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = Partner::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('description', 'LIKE', "%{$request->search}%")
                    ->orWhere('website', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        $sortBy = $request->sort_by ?? 'order';
        $sortOrder = $request->sort_order ?? 'asc';
        $query->orderBy($sortBy, $sortOrder);

        $items = $query->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'nullable|string|max:255',
            'logo'        => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'website'     => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'order'       => 'nullable|integer',
            'status'      => 'sometimes|boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        }

        if (!isset($validated['order']))  $validated['order'] = Partner::count() + 1;
        if (!isset($validated['status'])) $validated['status'] = true;

        $item = Partner::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Partner created successfully',
            'data' => $item,
        ], 201);
    }

    public function show(Partner $partner)
    {
        return response()->json(['success' => true, 'data' => $partner]);
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name'         => 'nullable|string|max:255',
            'logo'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'website'      => 'nullable|string|max:255',
            'description'  => 'nullable|string|max:500',
            'order'        => 'nullable|integer',
            'status'       => 'sometimes|boolean',
            'logo_removed' => 'sometimes|boolean',
        ]);

        $logoRemoved = filter_var($validated['logo_removed'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $hasNewFile  = $request->hasFile('logo');
        $hasExisting = !$logoRemoved && !empty($partner->logo);

        // Logo is mandatory: must end up with a valid logo (existing or new)
        if (!$hasNewFile && !$hasExisting) {
            return response()->json([
                'message' => 'The logo field is required.',
                'errors'  => [
                    'logo' => ['The logo field is required.'],
                ],
            ], 422);
        }

        // Handle new file upload
        if ($hasNewFile) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        } elseif ($logoRemoved) {
            // User explicitly cleared the logo — delete the file and clear DB
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $validated['logo'] = null;
        }
        // else: keep existing logo (no change)

        // Don't persist the flag to the DB — it's only for the update logic
        unset($validated['logo_removed']);

        $partner->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Partner updated successfully',
            'data'    => $partner->fresh(),
        ]);
    }

    public function destroy(Partner $partner)
    {
        if ($partner->logo) Storage::disk('public')->delete($partner->logo);
        $partner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Partner deleted successfully',
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'items'         => 'required|array',
            'items.*.id'    => 'required|integer|exists:partners,id',
            'items.*.order' => 'required|integer',
        ]);
        foreach ($request->items as $i) {
            Partner::where('id', $i['id'])->update(['order' => $i['order']]);
        }
        return response()->json(['success' => true, 'message' => 'Reordered']);
    }

    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array',
            'ids.*'  => 'integer|exists:partners,id',
            'status' => 'required|boolean',
        ]);
        Partner::whereIn('id', $request->ids)->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:partners,id',
        ]);
        $items = Partner::whereIn('id', $request->ids)->get();
        foreach ($items as $i) {
            if ($i->logo) Storage::disk('public')->delete($i->logo);
        }
        Partner::whereIn('id', $request->ids)->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }
}
