<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;

class SocialLinkPublicController extends Controller
{
    public function index()
    {
        $items = SocialLink::active()
            ->inWidget()
            ->ordered()
            ->get()
            ->map(fn($s) => [
                'id'       => $s->id,
                'platform' => $s->platform,
                'label'    => $s->label,
                'url'      => $s->url,
                'href'     => $s->href,
                'icon'     => $s->icon_or_default,
                'color'    => $s->color_or_default,
                'order'    => $s->order,
            ]);

        return response()->json([
            'success' => true,
            'data'    => $items,
        ]);
    }
}
