<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPublicController extends Controller
{
    /**
     * GET /api/public/blog
     * List published blog posts.
     */
    public function index(Request $request)
    {
        $query = BlogPost::active()->published()->ordered();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%")
                    ->orWhere('excerpt', 'LIKE', "%{$request->search}%")
                    ->orWhere('content', 'LIKE', "%{$request->search}%");
            });
        }

        $posts = $query->take((int) ($request->limit ?? 20))->get();

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /**
     * GET /api/public/blog/{slug}
     * Single post with approved comments.
     */
    public function show(string $slug)
    {
        $post = BlogPost::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $comments = $post->comments()->get();

        $related = BlogPost::active()
            ->published()
            ->where('id', '!=', $post->id)
            ->ordered()
            ->take(3)
            ->get();

        return response()->json([
            'success'  => true,
            'data'     => $post,
            'comments' => $comments,
            'related'  => $related,
        ]);
    }

    /**
     * POST /api/public/blog/{slug}/comments
     */
    public function storeComment(Request $request, string $slug)
    {
        $post = BlogPost::active()->where('slug', $slug)->firstOrFail();

        $user = $request->user(); // may be null for guests

        $validated = $request->validate([
            'content' => 'required|string|min:2|max:2000',
            'name'    => $user ? 'nullable|string|max:255' : 'required|string|max:255',
            'email'   => $user ? 'nullable|email|max:255'  : 'required|email|max:255',
        ]);

        $comment = BlogComment::create([
            'blog_post_id' => $post->id,
            'user_id'      => $user?->id,
            'name'         => $user?->name ?: $validated['name'],
            'email'        => $user?->email ?: $validated['email'],
            'content'      => $validated['content'],
            'is_approved'  => false, // moderation queue
            'ip_address'   => $request->ip(),
            'user_agent'   => substr((string) $request->userAgent(), 0, 255),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thanks! Your comment is awaiting moderation.',
            'data'    => [
                'id'         => $comment->id,
                'name'       => $comment->name,
                'content'    => $comment->content,
                'created_at' => $comment->created_at,
                'is_approved' => $comment->is_approved,
            ],
        ], 201);
    }
}
