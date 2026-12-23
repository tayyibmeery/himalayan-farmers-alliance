<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\AboutSection;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\TeamMember;
use App\Models\PricingPlan;
use App\Models\Faq;
use App\Models\BlogPost;
use App\Models\WhyUsSection;
use App\Models\ContactSection;
use App\Models\FooterSection;
use App\Models\GalleryItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LandingController extends Controller
{
    /**
     * Full landing payload — used by Landing.vue.
     */
    public function index()
    {
        try {
            $data = [
                'hero'         => HeroSlide::active()->ordered()->get(),
                'about'        => AboutSection::active()->get(),
                'services'     => Service::active()->ordered()->get(),
                'whyus'        => WhyUsSection::active()->get(),
                'projects'     => Project::active()->ordered()->get(),
                'gallery'      => GalleryItem::active()->ordered()->get(),
                'team'         => TeamMember::active()->ordered()->get(),
                'testimonials' => Testimonial::active()->ordered()->get(),
                'pricing'      => PricingPlan::active()->ordered()->get(),
                'faq'          => Faq::active()->ordered()->get(),
                'blog'         => BlogPost::active()->ordered()->take(4)->get(),
                'contact'      => ContactSection::active()->first(),
                'footer'       => FooterSection::active()->first(),
            ];

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Throwable $e) {
            Log::error('Landing API Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error fetching landing data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generic section endpoint — used by /landing/section/{type}
     */
    public function getSection($type)
    {
        return match ($type) {
            'hero'         => $this->getHero(),
            'about'        => $this->getAbout(),
            'services'     => $this->getServices(),
            'whyus'        => $this->getWhyUs(),
            'projects'     => $this->getProjects(),
            'gallery'      => $this->getGallery(),
            'team'         => $this->getTeam(),
            'testimonials' => $this->getTestimonials(),
            'pricing'      => $this->getPricing(),
            'faq'          => $this->getFaq(),
            'blog'         => $this->getBlog(),
            'contact'      => $this->getContact(),
            'footer'       => $this->getFooter(),
            default        => response()->json(['success' => false, 'message' => 'Unknown section'], 404),
        };
    }

    // Individual endpoint methods

    public function getHero()
    {
        return response()->json(HeroSlide::active()->ordered()->get());
    }

    public function getAbout()
    {
        return response()->json(AboutSection::active()->get());
    }

    public function getServices()
    {
        return response()->json(Service::active()->ordered()->get());
    }

    public function getWhyUs()
    {
        return response()->json(WhyUsSection::active()->first());
    }

    public function getProjects()
    {
        return response()->json([
            'success' => true,
            'data'    => Project::active()->ordered()->get(),
            'meta'    => ['sectors' => Project::getSectors()],
        ]);
    }

    public function getGallery()
    {
        return response()->json([
            'success' => true,
            'data'    => GalleryItem::active()->ordered()->get(),
            'meta'    => ['categories' => GalleryItem::getCategories()],
        ]);
    }

    public function getTeam()
    {
        return response()->json(TeamMember::active()->ordered()->get());
    }

    public function getTestimonials()
    {
        return response()->json(Testimonial::active()->ordered()->get());
    }

    public function getPricing()
    {
        return response()->json(PricingPlan::active()->ordered()->get());
    }

    public function getFaq()
    {
        return response()->json(Faq::active()->ordered()->get());
    }

    public function getBlog()
    {
        return response()->json(BlogPost::active()->ordered()->take(4)->get());
    }

    public function getContact()
    {
        return response()->json(ContactSection::active()->first());
    }

    public function getFooter()
    {
        return response()->json(FooterSection::active()->first());
    }
}



