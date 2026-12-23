<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index(Request $request)
    {
        $query = SocialLink::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('platform', 'LIKE', "%{$request->search}%")
                    ->orWhere('label', 'LIKE', "%{$request->search}%")
                    ->orWhere('url', 'LIKE', "%{$request->search}%");
            });
        }
        if ($request->platform) $query->where('platform', $request->platform);
        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        $sortBy = $request->sort_by ?? 'order';
        $sortOrder = $request->sort_order ?? 'asc';
        $query->orderBy($sortBy, $sortOrder);

        $items = $query->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data'    => $items,
            'meta'    => ['platforms' => SocialLink::getPlatforms()],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform'       => 'required|string|in:facebook,youtube,whatsapp,twitter,instagram,linkedin,tiktok',
            'label'          => 'nullable|string|max:100',
            'url'            => 'required|string|max:500',
            'icon'           => 'nullable|string|max:100',
            'color'          => 'nullable|string|max:20',
            'show_in_widget' => 'sometimes|boolean',
            'order'          => 'nullable|integer',
            'status'         => 'sometimes|boolean',
        ]);

        if (!isset($validated['order']))          $validated['order'] = SocialLink::count() + 1;
        if (!isset($validated['status']))         $validated['status'] = true;
        if (!isset($validated['show_in_widget'])) $validated['show_in_widget'] = true;

        $item = SocialLink::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Social link created successfully',
            'data'    => $item,
        ], 201);
    }

    public function show(SocialLink $socialLink)
    {
        return response()->json(['success' => true, 'data' => $socialLink]);
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $validated = $request->validate([
            'platform'       => 'sometimes|string|in:facebook,youtube,whatsapp,twitter,instagram,linkedin,tiktok',
            'label'          => 'nullable|string|max:100',
            'url'            => 'sometimes|string|max:500',
            'icon'           => 'nullable|string|max:100',
            'color'          => 'nullable|string|max:20',
            'show_in_widget' => 'sometimes|boolean',
            'order'          => 'nullable|integer',
            'status'         => 'sometimes|boolean',
        ]);

        $socialLink->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Social link updated successfully',
            'data'    => $socialLink,
        ]);
    }

    public function destroy(SocialLink $socialLink)
    {
        $socialLink->delete();
        return response()->json(['success' => true, 'message' => 'Social link deleted successfully']);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'items'         => 'required|array',
            'items.*.id'    => 'required|integer|exists:social_links,id',
            'items.*.order' => 'required|integer',
        ]);
        foreach ($request->items as $i) {
            SocialLink::where('id', $i['id'])->update(['order' => $i['order']]);
        }
        return response()->json(['success' => true, 'message' => 'Reordered']);
    }

    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array',
            'ids.*'  => 'integer|exists:social_links,id',
            'status' => 'required|boolean',
        ]);
        SocialLink::whereIn('id', $request->ids)->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:social_links,id',
        ]);
        SocialLink::whereIn('id', $request->ids)->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }
}
