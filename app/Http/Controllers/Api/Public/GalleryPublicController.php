<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryItem::active()->ordered();
        if ($request->category) $query->where('category', $request->category);
        $items = $query->get();

        return response()->json([
            'success' => true,
            'data' => $items,
            'meta' => ['categories' => GalleryItem::getCategories()],
        ]);
    }
}
