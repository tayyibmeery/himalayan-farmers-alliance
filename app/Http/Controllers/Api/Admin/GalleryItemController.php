<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryItemController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryItem::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%")
                    ->orWhere('description', 'LIKE', "%{$request->search}%")
                    ->orWhere('location', 'LIKE', "%{$request->search}%");
            });
        }
        if ($request->category) $query->where('category', $request->category);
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
            'meta' => ['categories' => GalleryItem::getCategories()],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'category'    => 'nullable|string|max:100',
            'location'    => 'nullable|string|max:255',
            'taken_at'    => 'nullable|date',
            'order'       => 'nullable|integer',
            'status'      => 'sometimes|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        }
        if (!isset($validated['order'])) $validated['order'] = GalleryItem::count() + 1;
        if (!isset($validated['status'])) $validated['status'] = true;

        $item = GalleryItem::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Gallery item created successfully',
            'data' => $item,
        ], 201);
    }

    public function show(GalleryItem $galleryItem)
    {
        return response()->json(['success' => true, 'data' => $galleryItem]);
    }

    public function update(Request $request, GalleryItem $galleryItem)
    {
        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'category'    => 'nullable|string|max:100',
            'location'    => 'nullable|string|max:255',
            'taken_at'    => 'nullable|date',
            'order'       => 'nullable|integer',
            'status'      => 'sometimes|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($galleryItem->image) {
                Storage::disk('public')->delete($galleryItem->image);
            }
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        }

        $galleryItem->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Gallery item updated successfully',
            'data' => $galleryItem,
        ]);
    }

    public function destroy(GalleryItem $galleryItem)
    {
        if ($galleryItem->image) Storage::disk('public')->delete($galleryItem->image);
        $galleryItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gallery item deleted successfully',
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'items'          => 'required|array',
            'items.*.id'     => 'required|integer|exists:gallery_items,id',
            'items.*.order'  => 'required|integer',
        ]);
        foreach ($request->items as $i) {
            GalleryItem::where('id', $i['id'])->update(['order' => $i['order']]);
        }
        return response()->json(['success' => true, 'message' => 'Reordered']);
    }

    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids'      => 'required|array',
            'ids.*'    => 'integer|exists:gallery_items,id',
            'status'   => 'required|boolean',
        ]);
        GalleryItem::whereIn('id', $request->ids)->update(['status' => $request->status]);
        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:gallery_items,id',
        ]);
        $items = GalleryItem::whereIn('id', $request->ids)->get();
        foreach ($items as $i) {
            if ($i->image) Storage::disk('public')->delete($i->image);
        }
        GalleryItem::whereIn('id', $request->ids)->delete();
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }
}
