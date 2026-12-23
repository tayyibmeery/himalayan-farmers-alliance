<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Partner;

class PartnerPublicController extends Controller
{
    public function index()
    {
        $items = Partner::active()->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }
}
