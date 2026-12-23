<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogComment::query()->with('blogPost:id,title,slug');

        if ($request->status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->status === 'approved') {
            $query->where('is_approved', true);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('email', 'LIKE', "%{$request->search}%")
                    ->orWhere('content', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->blog_post_id) {
            $query->where('blog_post_id', $request->blog_post_id);
        }

        $query->orderByDesc('created_at');

        return response()->json($query->paginate($request->per_page ?? 20));
    }

    public function approve(BlogComment $blogComment)
    {
        $blogComment->update(['is_approved' => true]);
        return response()->json(['success' => true, 'message' => 'Comment approved', 'data' => $blogComment]);
    }

    public function unapprove(BlogComment $blogComment)
    {
        $blogComment->update(['is_approved' => false]);
        return response()->json(['success' => true, 'message' => 'Comment unapproved', 'data' => $blogComment]);
    }

    public function destroy(BlogComment $blogComment)
    {
        $blogComment->delete();
        return response()->json(['success' => true, 'message' => 'Comment deleted']);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:blog_comments,id',
        ]);
        BlogComment::whereIn('id', $request->ids)->delete();
        return response()->json(['success' => true, 'message' => 'Comments deleted']);
    }
}
