<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\PricingPlan;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'hero_slides'    => HeroSlide::count(),
            'about_sections' => AboutSection::count(),
            'services'       => Service::count(),
            'projects'       => Project::count(),
            'gallery_items'  => GalleryItem::count(),
            'team_members'   => TeamMember::count(),
            'testimonials'   => Testimonial::count(),
            'pricing_plans'  => PricingPlan::count(),
            'faqs'           => Faq::count(),
            'blog_posts'     => BlogPost::count(),
            'quote_requests' => QuoteRequest::count(),
            'users'          => User::count(),
        ];

        // Quote request status breakdown
        $quoteStats = [
            'total'     => QuoteRequest::count(),
            'pending'   => QuoteRequest::where('status', 'pending')->count(),
            'contacted' => QuoteRequest::where('status', 'contacted')->count(),
            'completed' => QuoteRequest::where('status', 'completed')->count(),
            'this_month' => QuoteRequest::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        // Latest items for activity feed
        $recentQuotes = QuoteRequest::latest()->limit(5)
            ->get(['id', 'name', 'email', 'service', 'status', 'created_at']);

        $recentPosts = BlogPost::latest()->limit(5)
            ->get(['id', 'title', 'author', 'published_at', 'created_at']);

        $recentProjects = Project::latest()->limit(5)
            ->get(['id', 'title', 'sector', 'status_label', 'created_at']);

        $activities = collect();

        $recentQuotes->each(fn($q) => $activities->push([
            'key'        => 'quote-' . $q->id,
            'type'       => 'quote',
            'message'    => "Quote request from {$q->name}" . ($q->service ? " ({$q->service})" : ''),
            'user'       => $q->email,
            'created_at' => $q->created_at?->toIso8601String(),
            'ts'         => $q->created_at?->timestamp ?? 0,
        ]));

        $recentPosts->each(fn($p) => $activities->push([
            'key'        => 'post-' . $p->id,
            'type'       => 'blog',
            'message'    => "Blog post: {$p->title}",
            'user'       => $p->author ?? 'HFA Team',
            'created_at' => $p->created_at?->toIso8601String(),
            'ts'         => $p->created_at?->timestamp ?? 0,
        ]));

        $recentProjects->each(fn($p) => $activities->push([
            'key'        => 'project-' . $p->id,
            'type'       => 'project',
            'message'    => "Project: {$p->title}",
            'user'       => $p->sector ?? 'HFA',
            'created_at' => $p->created_at?->toIso8601String(),
            'ts'         => $p->created_at?->timestamp ?? 0,
        ]));

        $recentActivities = $activities->sortByDesc('ts')->take(10)
            ->map(function ($a) {
                unset($a['ts']);
                return $a;
            })
            ->values();

        return response()->json([
            'generated_at'      => now()->toIso8601String(),
            'counts'            => $counts,
            'quote_stats'       => $quoteStats,
            'recent_quotes'     => $recentQuotes,
            'recent_posts'      => $recentPosts,
            'recent_projects'   => $recentProjects,
            'recent_activities' => $recentActivities,
        ]);
    }
}
